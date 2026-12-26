<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Memo;
use App\Models\MemoFile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Memo Internal (26 Des 2026, rev-2) — catatan internal DISHUB Kota Batu.
 *
 * - Lihat: semua role (menu 41 view). DRAFT hanya terlihat pembuat + role boleh
 *   edit (canEdit(41)); viewer biasa hanya memo terbit.
 * - CRUD: role privilege edit menu 41 (admin/verifikator/vendor/superadmin) —
 *   middleware menuPrivilege di routes.
 * - Prioritas: normal | penting | urgent. Penugasan: multiple (pivot memo_users).
 * - Lampiran: majemuk (memo_files), disk 'local' (PRIVATE), maks 10 MB/file,
 *   purge otomatis 3 bulan setelah due date (memo:purge-lampiran).
 * - Form create/edit = MODAL (partial _form) — submit AJAX (JSON); fallback
 *   redirect + flash bila tanpa header X-Requested-With.
 */
class MemoController extends Controller
{
    /** Ekstensi lampiran yang diizinkan (dokumen internal + gambar). */
    private const LAMPIRAN_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,jpg,jpeg,png';
    private const LAMPIRAN_MAX_KB = 10240; // 10 MB per file
    /** Ekstensi yang bisa di-preview inline (render browser native). */
    private const PREVIEW_EXT = ['jpg', 'jpeg', 'png', 'pdf', 'txt', 'csv'];

    public function index(Request $request)
    {
        $user = $request->user();
        $canManage = $user->canEdit(41);

        $q = Memo::query()->with(['pembuat', 'penerima', 'files']);

        // Draft hanya terlihat yg boleh edit (pembuat termasuk di dalamnya)
        if (!$canManage) {
            $q->where('status', 'terbit');
        }

        if (in_array($request->input('prioritas'), ['normal', 'penting', 'urgent'], true)) {
            $q->where('prioritas', $request->input('prioritas'));
        }
        if ($request->filled('ditugaskan')) {
            $q->whereHas('penerima', fn ($w) => $w->whereKey($request->input('ditugaskan')));
        }
        $today = now()->startOfDay();
        $statusDue = $request->input('status_due');
        if ($statusDue === 'terlambat') {
            $q->whereNull('selesai_pada')->whereDate('due_date', '<', $today->toDateString());
        } elseif ($statusDue === 'jatuh_tempo') {
            $q->whereNull('selesai_pada')
                ->whereBetween('due_date', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()]);
        } elseif ($statusDue === 'aman') {
            $q->whereNull('selesai_pada')->whereDate('due_date', '>', $today->copy()->addDays(7)->toDateString());
        } elseif ($statusDue === 'selesai') {
            $q->whereNotNull('selesai_pada');
        }
        if ($canManage && in_array($request->input('status_memo'), ['draft', 'terbit'], true)) {
            $q->where('status', $request->input('status_memo'));
        }
        if ($request->filled('search')) {
            $s = $request->input('search');
            $q->where(function ($w) use ($s) {
                $w->where('judul', 'like', "%{$s}%")->orWhere('isi', 'like', "%{$s}%");
            });
        }

        // Ringkasan = data yang LIHAT oleh user ini (bukan filter — pola kartu master)
        $baseSum = Memo::query();
        if (!$canManage) {
            $baseSum->where('status', 'terbit');
        }
        $summary = [
            'total' => (clone $baseSum)->count(),
            'urgent' => (clone $baseSum)->where('prioritas', 'urgent')->count(),
            // Memo yang SUDAH DITANDAI SELESAI tidak dihitung terlambat/jatuh tempo
            // (kebijakan owner 26 Des 2026 — "tandai selesai").
            'terlambat' => (clone $baseSum)->whereNull('selesai_pada')->whereDate('due_date', '<', $today->toDateString())->count(),
            'jatuh_tempo' => (clone $baseSum)->whereNull('selesai_pada')
                ->whereBetween('due_date', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])
                ->count(),
        ];

        $memos = $q->orderByDesc('created_at')
            ->paginate(in_array($request->input('per_page'), [25, 50, 100], true) ? (int) $request->input('per_page') : 25)
            ->withQueryString();
        $perPage = in_array($request->input('per_page'), [25, 50, 100], true) ? (int) $request->input('per_page') : 25;
        $users = User::where('active', 1)->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'username']);

        return view('pages.memo.index', compact('memos', 'summary', 'users', 'perPage', 'canManage'));
    }

    /** Partial modal form (create). */
    public function create()
    {
        $memo = null;
        $users = $this->daftarUser();
        $roles = Role::orderBy('id')->get(['id', 'name']);

        return view('pages.memo._form', compact('memo', 'users', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $memo = Memo::create([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'prioritas' => $data['prioritas'],
            'status' => $data['status'],
            'dibuat_oleh' => $request->user()->id,
            'due_date' => $data['due_date'],
        ]);
        $memo->penerima()->sync($this->resolvePenerima($data));
        $this->simpanLampiran($request, $memo);

        ActivityLog::catat('Tambah Memo', $this->ringkasMemo($memo->fresh(['penerima', 'files'])));

        return $this->responsSimpan($request, $memo, 'Memo berhasil ' . ($memo->status === 'draft' ? 'disimpan sebagai draft.' : 'diterbitkan.'));
    }

    /** Partial modal detail. */
    public function show(Request $request, Memo $memo)
    {
        $this->guardDraft($request, $memo);
        $memo->load(['pembuat', 'penerima', 'files']);

        return view('pages.memo._detail', compact('memo'));
    }

    /** Partial modal form (edit). */
    public function edit(Memo $memo)
    {
        $users = $this->daftarUser();
        $roles = Role::orderBy('id')->get(['id', 'name']);
        $memo->load(['penerima', 'files']);

        return view('pages.memo._form', compact('memo', 'users', 'roles'));
    }

    public function update(Request $request, Memo $memo)
    {
        $data = $this->validasi($request);

        $memo->update([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'prioritas' => $data['prioritas'],
            'status' => $data['status'],
            'due_date' => $data['due_date'],
        ]);
        $memo->penerima()->sync($this->resolvePenerima($data));

        // Hapus file yang dicentang (hanya milik memo ini)
        if ($request->filled('hapus_file')) {
            $ids = array_map('strval', (array) $request->input('hapus_file'));
            foreach ($memo->files as $f) {
                if (in_array((string) $f->id, $ids, true)) {
                    if (Storage::disk('local')->exists($f->path)) {
                        Storage::disk('local')->delete($f->path);
                    }
                    $f->delete();
                }
            }
        }
        $this->simpanLampiran($request, $memo);

        ActivityLog::catat('Ubah Memo', $this->ringkasMemo($memo->fresh(['penerima', 'files'])));

        return $this->responsSimpan($request, $memo, 'Memo berhasil diperbarui.');
    }

    public function destroy(Request $request, Memo $memo)
    {
        $ringkas = $this->ringkasMemo($memo->load(['penerima', 'files']));
        foreach ($memo->files as $f) {
            if (Storage::disk('local')->exists($f->path)) {
                Storage::disk('local')->delete($f->path);
            }
        }
        // Cascade EKSPLISIT (FK level DB tidak ada — lihat migrasi 130100/130200)
        $memo->penerima()->detach();
        $memo->files()->delete();
        $memo->delete();
        ActivityLog::catat('Hapus Memo', $ringkas);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Memo berhasil dihapus.']);
        }

        return redirect()->route('memo.index')->with('success', 'Memo berhasil dihapus.');
    }

    /**
     * Toggle "Tandai Selesai" (rev-3, owner approved 26 Des 2026) — memo selesai
     * tidak lagi dihitung Terlambat/Jatuh Tempo (badge "Selesai", kartu & filter
     * ikut). Bolak-balik: tandai / batalkan. Role boleh edit menu 41.
     */
    public function toggleSelesai(Request $request, Memo $memo)
    {
        $selesai = !$memo->selesai_pada;
        $memo->update(['selesai_pada' => $selesai ? now() : null]);

        ActivityLog::catat(
            $selesai ? 'Selesaikan Memo' : 'Batalkan Selesai',
            $this->ringkasMemo($memo->fresh(['penerima', 'files']))
        );

        return redirect()->route('memo.index')->with(
            'success',
            $selesai ? 'Memo ditandai selesai — tidak lagi dihitung terlambat.' : 'Status selesai dibatalkan.'
        );
    }

    /** Unduh satu lampiran (disk private — WAJIB lewat route ini). */
    public function downloadFile(Request $request, Memo $memo, MemoFile $file)
    {
        $this->guardDraft($request, $memo);
        if ($file->memo_id !== $memo->id) {
            abort(404);
        }
        if (!$file->aktif) {
            abort(404, 'Lampiran sudah dihapus otomatis (retensi 3 bulan setelah due date) atau diganti.');
        }

        return Storage::disk('local')->download($file->path, $file->nama ?: basename($file->path));
    }

    /**
     * Preview inline lampiran (26 Des 2026): gambar (jpg/png), pdf, txt, csv
     * di-render browser lewat iframe/<img>. Format office (doc/xls/ppt) TIDAK
     * bisa di-preview browser native → 400 (UI pakai unduh). Guard sama dgn
     * unduh (draft 403 utk viewer-only; file purged 404).
     */
    public function previewFile(Request $request, Memo $memo, MemoFile $file)
    {
        $this->guardDraft($request, $memo);
        if ($file->memo_id !== $memo->id) {
            abort(404);
        }
        if (!$file->aktif) {
            abort(404, 'Lampiran sudah dihapus otomatis (retensi 3 bulan setelah due date) atau diganti.');
        }

        $ext = strtolower(pathinfo($file->nama, PATHINFO_EXTENSION));
        if (!in_array($ext, self::PREVIEW_EXT, true)) {
            abort(400, 'Format ' . ($ext ?: '?') . ' tidak dapat di-preview — silakan unduh.');
        }

        $abs = Storage::disk('local')->path($file->path);
        $mime = Storage::disk('local')->mimeType($file->path) ?: 'application/octet-stream';

        return response()->file($abs, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline', // tanpa filename (aman utk nama ber-quote/spasi)
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // ================= internals =================

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'prioritas' => 'required|in:normal,penting,urgent',
            'status' => 'required|in:draft,terbit',
            'ditugaskan' => 'nullable|array',
            'ditugaskan.*' => 'exists:users,id',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
            'due_date' => 'required|date',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'file|mimes:' . self::LAMPIRAN_MIMES . '|max:' . self::LAMPIRAN_MAX_KB,
        ], [
            'lampiran.*.max' => 'Ukuran tiap lampiran maks ' . round(self::LAMPIRAN_MAX_KB / 1024) . ' MB.',
            'lampiran.*.mimes' => 'Tipe lampiran: pdf, doc(x), xls(x), ppt(x), csv, txt, jpg, png.',
            'ditugaskan.*.exists' => 'Ada user penugasan yang tidak valid.',
            'roles.*.exists' => 'Ada role penugasan yang tidak valid.',
        ]);
    }

    /**
     * Resolve penerima = user yang dicentang + SEMUA user aktif dari role yang
     * dicentang (permintaan owner 26 Des: by role or by user + "ke semua
     * orang" = semua user ter-resolve client-side ikut tersimpan snapshot).
     * Snapshot saat simpan (bukan relasi dinamis) — sesuai frasa "when role
     * di-checked, semua user dgn role itu akan ke-assign".
     */
    private function resolvePenerima(array $data): array
    {
        $ids = array_map('intval', $data['ditugaskan'] ?? []);

        $roleIds = array_map('intval', $data['roles'] ?? []);
        if ($roleIds) {
            $userIds = User::whereIn('role_id', $roleIds)->where('active', 1)->pluck('id');
            $ids = array_merge($ids, $userIds->all());
        }

        return array_values(array_unique($ids));
    }

    private function guardDraft(Request $request, Memo $memo): void
    {
        if ($memo->status === 'draft' && !$request->user()->canEdit(41)) {
            abort(403, 'Memo draft hanya terlihat pembuat dan pengelola memo.');
        }
    }

    private function simpanLampiran(Request $request, Memo $memo): void
    {
        foreach ($request->file('lampiran', []) as $file) {
            $path = $file->store('memo_attachments', 'local'); // disk local = private
            $memo->files()->create([
                'path' => $path,
                'nama' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ]);
        }
    }

    private function responsSimpan(Request $request, Memo $memo, string $pesan)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $pesan]);
        }

        return redirect()->route('memo.index')->with('success', $pesan);
    }

    private function daftarUser()
    {
        // role_id WAJIB di-select (dipakai data-role utk sync penugasan per role
        // di form modal — rev-4; tanpa ini data-role kosong & sync role tidak match)
        return User::where('active', 1)->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'username', 'role_id']);
    }

    private function ringkasMemo(Memo $memo): string
    {
        $penerima = $memo->penerima->isNotEmpty() ? $memo->tugas_label : 'semua (tanpa tugas spesifik)';
        $nFile = $memo->files->count();

        return sprintf(
            '"%s" — prioritas %s (%s), ditugaskan ke %s, due %s%s',
            $memo->judul,
            $memo->prioritas_label,
            strtolower($memo->status_label),
            $penerima,
            $memo->due_date?->translatedFormat('d/m/Y') ?? '-',
            $nFile > 0 ? ", {$nFile} lampiran" : ''
        );
    }
}
