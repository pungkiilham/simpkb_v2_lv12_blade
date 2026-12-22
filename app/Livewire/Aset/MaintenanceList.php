<?php

namespace App\Livewire\Aset;

use App\Models\Asset;
use App\Models\AssetMaintenance;
use App\Models\AssetMaintenancePhoto;
use App\Support\ImageCompressor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * Perawatan Aset — jadwal time-based, auto-berulang interval N bulan,
 * riwayat + dokumentasi foto (maks 5, ≤600px). Privilege menu 39:
 * admin/superadmin/vendor tulis; role lain view-only. Record "selesai"
 * = riwayat permanen (tidak bisa dihapus).
 */
class MaintenanceList extends Component
{
    use WithPagination;
    use WithFileUploads;
    use HasAsetPermission;

    public const MAX_FOTOS = 5;
    public const FOTO_MAX_DIM = 600;

    public string $search = '';
    public string $statusFilter = '';
    public string $jenisFilter = '';
    public string $bulanFilter = '';
    public string $assetFilter = '';

    protected $queryString = ['search', 'statusFilter', 'jenisFilter', 'bulanFilter', 'assetFilter'];

    // Form tambah/edit (modal)
    public bool $showForm = false;
    public ?string $editId = null;
    public string $fAsset = '';
    public string $fJenis = 'rutin';
    public string $fJudul = '';
    public string $fTanggal = '';
    public string $fCatatan = '';
    public string $fPelaksana = '';
    public int $fInterval = 0;
    public $fFotos = [];
    public array $existingFotos = [];
    public array $deletePhotoIds = [];

    // Modal tandai selesai
    public bool $showSelesai = false;
    public ?string $selesaiId = null;
    public ?string $selesaiJudul = null;
    public string $selesaiTanggal = '';
    public string $selesaiCatatan = '';

    public $message = null;
    public $messageType = 'success';

    public function mount()
    {
        $a = (string) request()->query('asset', '');
        $this->assetFilter = ($a !== '' && Asset::find($a)) ? $a : '';
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'statusFilter', 'jenisFilter', 'bulanFilter', 'assetFilter'], true)) {
            $this->resetPage();
        }
    }

    private function setMsg(?string $text, string $type = 'success'): void
    {
        $this->message = $text;
        $this->messageType = $type;
    }

    private function resetForm(): void
    {
        $this->editId = null;
        $this->fAsset = '';
        $this->fJenis = 'rutin';
        $this->fJudul = '';
        $this->fTanggal = date('Y-m-d');
        $this->fCatatan = '';
        $this->fPelaksana = '';
        $this->fInterval = 0;
        $this->fFotos = [];
        $this->existingFotos = [];
        $this->deletePhotoIds = [];
    }

    public function openAdd()
    {
        if (!$this->canWrite(39)) {
            $this->setMsg('Anda tidak punya hak tambah jadwal perawatan.', 'error');
            return;
        }
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(string $id)
    {
        if (!$this->canWrite(39)) {
            $this->setMsg('Anda tidak punya hak ubah record perawatan.', 'error');
            return;
        }
        $m = AssetMaintenance::with('photos')->find($id);
        if (!$m) {
            return;
        }
        $this->resetForm();
        $this->editId = $m->id;
        $this->fAsset = $m->asset_id;
        $this->fJenis = $m->jenis;
        $this->fJudul = $m->judul;
        $this->fTanggal = (string) $m->tanggal_jadwal?->format('Y-m-d');
        $this->fCatatan = (string) $m->catatan_rencana;
        $this->fPelaksana = (string) $m->pelaksana;
        $this->fInterval = (int) $m->interval_bulan;
        $this->existingFotos = $m->photos->map(fn ($p) => ['id' => $p->id, 'path' => $p->path])->all();
        $this->showForm = true;
    }

    public function updatedFFotos($value)
    {
        $this->validate([
            'fFotos' => 'nullable|array|max:' . self::MAX_FOTOS,
            'fFotos.*' => 'image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ], [
            'fFotos.max' => 'Maksimal ' . self::MAX_FOTOS . ' foto dokumentasi per record.',
        ]);
    }

    public function save()
    {
        if (!$this->canWrite(39)) {
            $this->setMsg('Anda tidak punya hak simpan record perawatan.', 'error');
            return;
        }

        $this->validate([
            'fAsset' => 'required|exists:assets,id',
            'fJenis' => 'required|in:rutin,perbaikan,inspeksi',
            'fJudul' => 'required|string|max:150',
            'fTanggal' => 'required|date',
            'fCatatan' => 'nullable|string|max:2000',
            'fPelaksana' => 'nullable|string|max:120',
            'fInterval' => 'required|integer|min:0|max:120',
            'fFotos' => 'nullable|array|max:' . self::MAX_FOTOS,
            'fFotos.*' => 'image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ], [
            'fAsset.required' => 'Aset wajib dipilih.',
            'fAsset.exists' => 'Aset tidak ditemukan.',
            'fJudul.required' => 'Judul pekerjaan wajib diisi.',
            'fTanggal.required' => 'Tanggal jadwal wajib diisi.',
            'fInterval.max' => 'Interval maksimal 120 bulan.',
        ]);

        $keepExisting = count($this->existingFotos) - count($this->deletePhotoIds);
        if ($keepExisting + count($this->fFotos) > self::MAX_FOTOS) {
            $this->setMsg('Total foto melebihi ' . self::MAX_FOTOS . ' (existing ' . $keepExisting . ' + baru ' . count($this->fFotos) . ').', 'error');
            return;
        }

        $data = [
            'asset_id' => $this->fAsset,
            'jenis' => $this->fJenis,
            'judul' => $this->fJudul,
            'tanggal_jadwal' => $this->fTanggal,
            'catatan_rencana' => $this->fCatatan ?: null,
            'pelaksana' => $this->fPelaksana ?: null,
            'interval_bulan' => (int) $this->fInterval,
        ];

        $isEdit = (bool) $this->editId;
        if ($isEdit) {
            $m = AssetMaintenance::findOrFail($this->editId);
            $m->update($data);
        } else {
            $data['status'] = 'terjadwal';
            $data['user_id'] = auth()->id();
            $m = new AssetMaintenance($data);
            $m->id = (string) Str::uuid();
            $m->save();
        }

        // hapus foto yang dicentang
        foreach ($this->deletePhotoIds as $pid) {
            $p = AssetMaintenancePhoto::where('id', $pid)->where('maintenance_id', $m->id)->first();
            if ($p) {
                Storage::disk('public')->delete($p->path);
                $p->delete();
            }
        }

        // foto baru: kompres ≤600px
        $pos = AssetMaintenancePhoto::where('maintenance_id', $m->id)->max('position') ?? 0;
        foreach ((array) $this->fFotos as $foto) {
            if (!$foto) {
                continue;
            }
            $tmp = $foto->getRealPath();
            $norm = ImageCompressor::normalizeForUpload($tmp, $foto->getMimeType(), self::FOTO_MAX_DIM);
            $contents = $norm ? $norm['contents'] : (string) file_get_contents($tmp);
            $ext = $norm['ext'] ?? 'jpg';
            $path = 'asset_maintenance_photos/' . Str::uuid() . '-' . time() . '.' . $ext;
            Storage::disk('public')->put($path, $contents);
            $pos++;
            $ph = new AssetMaintenancePhoto(['maintenance_id' => $m->id, 'path' => $path, 'position' => $pos]);
            $ph->id = (string) Str::uuid();
            $ph->save();
        }

        $this->showForm = false;
        $this->setMsg($isEdit
            ? 'Record perawatan diperbarui.'
            : 'Jadwal dibuat: ' . $m->judul . ' (' . $m->tanggal_jadwal->translatedFormat('d M Y') . ').');
        $this->resetForm();
    }
    public function openSelesai(string $id)
    {
        if (!$this->canWrite(39)) {
            $this->setMsg('Anda tidak punya hak menandai selesai.', 'error');
            return;
        }
        $m = AssetMaintenance::find($id);
        if (!$m || $m->status !== 'terjadwal') {
            return;
        }
        $this->selesaiId = $m->id;
        $this->selesaiJudul = $m->judul;
        $this->selesaiTanggal = date('Y-m-d');
        $this->selesaiCatatan = '';
        $this->showSelesai = true;
    }

    /**
     * Tandai selesai + laporan pelaksanaan. Jika interval_bulan > 0 →
     * jadwal berikutnya otomatis dibuat (tanggal = selesai + N bulan,
     * catatan rencana terbawa dan bisa diedit kemudian).
     */
    public function simpanSelesai()
    {
        if (!$this->canWrite(39)) {
            $this->setMsg('Anda tidak punya hak menandai selesai.', 'error');
            return;
        }
        $m = AssetMaintenance::find($this->selesaiId);
        if (!$m || $m->status !== 'terjadwal') {
            $this->showSelesai = false;
            return;
        }

        $this->validate([
            'selesaiTanggal' => 'required|date',
            'selesaiCatatan' => 'required|string|max:2000',
        ], [
            'selesaiTanggal.required' => 'Tanggal selesai wajib diisi.',
            'selesaiCatatan.required' => 'Catatan pelaksanaan wajib diisi (pekerjaan apa yang dilakukan / temuan).',
        ]);

        $m->status = 'selesai';
        $m->tanggal_selesai = $this->selesaiTanggal;
        $m->catatan_pelaksanaan = $this->selesaiCatatan;
        $m->save();

        $nextMsg = '';
        if ($m->interval_bulan > 0) {
            $next = new AssetMaintenance([
                'asset_id' => $m->asset_id,
                'jenis' => $m->jenis,
                'judul' => $m->judul,
                'tanggal_jadwal' => $m->tanggal_selesai->copy()->addMonths($m->interval_bulan)->toDateString(),
                'status' => 'terjadwal',
                'catatan_rencana' => $m->catatan_rencana, // catatan rencana terbawa (bisa diedit)
                'pelaksana' => $m->pelaksana,
                'interval_bulan' => $m->interval_bulan,
                'user_id' => auth()->id(),
            ]);
            $next->id = (string) Str::uuid();
            $next->save();
            $nextMsg = ' Jadwal berikutnya otomatis: ' . $next->tanggal_jadwal->translatedFormat('d M Y') . '.';
        }

        $this->showSelesai = false;
        $this->setMsg('Perawatan selesai dicatat: ' . $m->judul . '.' . $nextMsg);
    }

    public function batal(string $id)
    {
        if (!$this->canWrite(39)) {
            $this->setMsg('Anda tidak punya hak mengubah status.', 'error');
            return;
        }
        $m = AssetMaintenance::find($id);
        if (!$m) {
            return;
        }
        $m->update(['status' => 'batal']);
        $this->setMsg('Record ditandai BATAL (jejak riwayat tetap tersimpan).');
    }

    public function hapus(string $id)
    {
        if (!$this->canDelete(39)) {
            $this->setMsg('Anda tidak punya hak hapus record perawatan.', 'error');
            return;
        }
        $m = AssetMaintenance::find($id);
        if (!$m) {
            return;
        }
        if ($m->status === 'selesai') {
            $this->setMsg('Record SELESAI adalah riwayat permanen dan tidak bisa dihapus.', 'error');
            return;
        }
        foreach ($m->photos as $p) {
            Storage::disk('public')->delete($p->path);
        }
        $m->delete();
        $this->setMsg('Record perawatan dihapus.');
    }

    public function render()
    {
        $q = AssetMaintenance::query()->with(['asset', 'photos', 'user']);

        if ($this->search !== '') {
            $s = $this->search;
            $q->where(function ($w) use ($s) {
                $w->where('judul', 'like', "%{$s}%")
                    ->orWhere('pelaksana', 'like', "%{$s}%")
                    ->orWhereHas('asset', function ($a) use ($s) {
                        $a->where('nama', 'like', "%{$s}%")
                            ->orWhere('kode_inventaris', 'like', "%{$s}%");
                    });
            });
        }
        if ($this->statusFilter !== '') {
            $q->where('status', $this->statusFilter);
        }
        if ($this->jenisFilter !== '') {
            $q->where('jenis', $this->jenisFilter);
        }
        if ($this->bulanFilter !== '' && preg_match('/^\d{4}-\d{2}$/', $this->bulanFilter)) {
            $q->whereDate('tanggal_jadwal', 'like', $this->bulanFilter . '%');
        }
        if ($this->assetFilter !== '') {
            $q->where('asset_id', $this->assetFilter);
        }

        $records = $q->orderByRaw("CASE status WHEN 'terjadwal' THEN 0 WHEN 'selesai' THEN 1 ELSE 2 END")
            ->orderBy('tanggal_jadwal')
            ->paginate(25);

        $today = now()->startOfDay();
        $ringkasan = [
            'terjadwal' => AssetMaintenance::where('status', 'terjadwal')->count(),
            'terlambat' => AssetMaintenance::where('status', 'terjadwal')
                ->whereDate('tanggal_jadwal', '<', $today->toDateString())->count(),
            'jatuh_tempo' => AssetMaintenance::where('status', 'terjadwal')
                ->whereDate('tanggal_jadwal', '>=', $today->toDateString())
                ->whereDate('tanggal_jadwal', '<=', $today->copy()->addDays(7)->toDateString())->count(),
            'selesai_bulan' => AssetMaintenance::where('status', 'selesai')
                ->whereYear('tanggal_selesai', now()->year)
                ->whereMonth('tanggal_selesai', now()->month)->count(),
        ];

        $assets = Asset::orderBy('nama')->get(['id', 'kode_inventaris', 'nama']);

        return view('livewire.aset.maintenance-list', compact('records', 'ringkasan', 'assets'));
    }
}
