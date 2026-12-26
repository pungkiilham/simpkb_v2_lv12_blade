<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Memo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Memo Internal (26 Des 2026) — catatan internal DISHUB Kota Batu.
 *
 * Keputusan owner:
 * - Lihat: semua role login (menu 41, privilege view).
 * - CRUD: role dgn privilege edit menu 41 (admin/verifikator/vendor/superadmin) —
 *   ditegakkan middleware menuPrivilege di routes; role penguji view-only.
 * - Lampiran: disk 'local' (PRIVATE — tidak publik), maks 10 MB, di-purge otomatis
 *   3 bulan setelah due date (command memo:purge-lampiran + cron harian).
 */
class MemoController extends Controller
{
    /** Ekstensi lampiran yang diizinkan (dokumen internal + gambar). */
    private const LAMPIRAN_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,jpg,jpeg,png';
    private const LAMPIRAN_MAX_KB = 10240; // 10 MB

    public function index(Request $request)
    {
        $q = Memo::query()->with(['pembuat', 'penerima']);

        if (in_array($request->input('prioritas'), ['penting', 'kritis'], true)) {
            $q->where('prioritas', $request->input('prioritas'));
        }
        if ($request->filled('ditugaskan')) {
            $q->where('ditugaskan_ke', $request->input('ditugaskan'));
        }
        $today = now()->startOfDay();
        $status = $request->input('status_due');
        if ($status === 'terlambat') {
            $q->whereDate('due_date', '<', $today->toDateString());
        } elseif ($status === 'jatuh_tempo') {
            $q->whereBetween('due_date', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()]);
        } elseif ($status === 'aman') {
            $q->whereDate('due_date', '>', $today->copy()->addDays(7)->toDateString());
        }
        if ($request->filled('search')) {
            $s = $request->input('search');
            $q->where(function ($w) use ($s) {
                $w->where('judul', 'like', "%{$s}%")->orWhere('isi', 'like', "%{$s}%");
            });
        }

        // Ringkasan = SELURUH data (di luar filter — pola kartu ringkasan master)
        $summary = [
            'total' => Memo::count(),
            'kritis' => Memo::where('prioritas', 'kritis')->count(),
            'terlambat' => Memo::whereDate('due_date', '<', $today->toDateString())->count(),
            'jatuh_tempo' => Memo::whereBetween('due_date', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])->count(),
        ];

        $memos = $q->orderByDesc('created_at')
            ->paginate(in_array($request->input('per_page'), [25, 50, 100], true) ? (int) $request->input('per_page') : 25)
            ->withQueryString();
        $perPage = in_array($request->input('per_page'), [25, 50, 100], true) ? (int) $request->input('per_page') : 25;
        $users = User::where('active', 1)->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'username']);

        return view('pages.memo.index', compact('memos', 'summary', 'users', 'perPage'));
    }

    public function create()
    {
        $memo = null;
        $users = User::where('active', 1)->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'username']);

        return view('pages.memo.form', compact('memo', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'prioritas' => 'required|in:penting,kritis',
            'ditugaskan_ke' => 'nullable|exists:users,id',
            'due_date' => 'required|date',
            'lampiran' => 'nullable|file|mimes:' . self::LAMPIRAN_MIMES . '|max:' . self::LAMPIRAN_MAX_KB,
        ], [
            'lampiran.max' => 'Ukuran lampiran maks ' . round(self::LAMPIRAN_MAX_KB / 1024) . ' MB.',
            'lampiran.mimes' => 'Tipe lampiran: pdf, doc(x), xls(x), ppt(x), csv, txt, jpg, png.',
        ]);

        // Lampiran OPSIONAL — tanpa guard hasFile: store() on null → 500 (ketangkap E2E)
        $lampiran = $request->hasFile('lampiran') ? $this->simpanLampiran($request) : [];

        $memo = Memo::create([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'prioritas' => $data['prioritas'],
            'ditugaskan_ke' => $data['ditugaskan_ke'] ?: null,
            'dibuat_oleh' => $request->user()->id,
            'due_date' => $data['due_date'],
            'lampiran_path' => $lampiran['path'] ?? null,
            'lampiran_nama' => $lampiran['nama'] ?? null,
            'lampiran_size' => $lampiran['size'] ?? null,
        ]);

        ActivityLog::catat('Tambah Memo', $this->ringkasMemo($memo));

        return redirect()->route('memo.index')->with('success', 'Memo berhasil ditambahkan.');
    }

    /** Partial HTML utk modal "Lihat" (pola preview-hasil). */
    public function show(Memo $memo)
    {
        $memo->load(['pembuat', 'penerima']);

        return view('pages.memo._detail', compact('memo'));
    }

    public function edit(Memo $memo)
    {
        $users = User::where('active', 1)->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'username']);

        return view('pages.memo.form', compact('memo', 'users'));
    }

    public function update(Request $request, Memo $memo)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'prioritas' => 'required|in:penting,kritis',
            'ditugaskan_ke' => 'nullable|exists:users,id',
            'due_date' => 'required|date',
            'lampiran' => 'nullable|file|mimes:' . self::LAMPIRAN_MIMES . '|max:' . self::LAMPIRAN_MAX_KB,
            'hapus_lampiran' => 'nullable',
        ], [
            'lampiran.max' => 'Ukuran lampiran maks ' . round(self::LAMPIRAN_MAX_KB / 1024) . ' MB.',
            'lampiran.mimes' => 'Tipe lampiran: pdf, doc(x), xls(x), ppt(x), csv, txt, jpg, png.',
        ]);

        $updates = [
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'prioritas' => $data['prioritas'],
            'ditugaskan_ke' => $data['ditugaskan_ke'] ?: null,
            'due_date' => $data['due_date'],
        ];

        // Hapus lampiran eksisting (checkbox) ATAU ganti dgn file baru
        $hapusCheckbox = $request->filled('hapus_lampiran');
        $adaBaru = $request->hasFile('lampiran');
        if ($memo->lampiran_path && ($hapusCheckbox || $adaBaru)) {
            Storage::disk('local')->delete($memo->lampiran_path);
            $memo->lampiran_path = null;
            $memo->lampiran_nama = null;
            $memo->lampiran_size = null;
        }
        if ($adaBaru) {
            $lampiran = $this->simpanLampiran($request);
            $updates['lampiran_path'] = $lampiran['path'];
            $updates['lampiran_nama'] = $lampiran['nama'];
            $updates['lampiran_size'] = $lampiran['size'];
        } elseif ($hapusCheckbox) {
            $updates['lampiran_path'] = null;
            $updates['lampiran_nama'] = null;
            $updates['lampiran_size'] = null;
        }

        $memo->update($updates);
        ActivityLog::catat('Ubah Memo', $this->ringkasMemo($memo));

        return redirect()->route('memo.index')->with('success', 'Memo berhasil diperbarui.');
    }

    public function destroy(Memo $memo)
    {
        $ringkas = $this->ringkasMemo($memo);
        if ($memo->lampiran_path) {
            Storage::disk('local')->delete($memo->lampiran_path);
        }
        $memo->delete();
        ActivityLog::catat('Hapus Memo', $ringkas);

        return redirect()->route('memo.index')->with('success', 'Memo berhasil dihapus.');
    }

    /** Unduh lampiran (disk private — WAJIB lewat route ini, bukan /storage). */
    public function downloadLampiran(Memo $memo)
    {
        if (!$memo->lampiran_path || !Storage::disk('local')->exists($memo->lampiran_path)) {
            abort(404, 'Lampiran tidak ada (sudah dihapus otomatis setelah 3 bulan due date, atau diganti).');
        }

        return Storage::disk('local')->download(
            $memo->lampiran_path,
            $memo->lampiran_nama ?: basename($memo->lampiran_path)
        );
    }

    private function simpanLampiran(Request $request): array
    {
        $file = $request->file('lampiran');
        $path = $file->store('memo_attachments', 'local'); // disk local = storage/app/private

        return [
            'path' => $path,
            'nama' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
        ];
    }

    private function ringkasMemo(Memo $memo): string
    {
        $penerima = $memo->penerima?->nama_lengkap ?? $memo->penerima?->username ?? 'semua (tanpa tugas spesifik)';

        return sprintf(
            '"%s" — prioritas %s, ditugaskan ke %s, due %s%s',
            $memo->judul,
            $memo->prioritas_label,
            $penerima,
            $memo->due_date?->translatedFormat('d/m/Y') ?? '-',
            $memo->lampiran_nama ? ', lampiran: ' . $memo->lampiran_nama : ''
        );
    }
}
