<?php

namespace App\Livewire;

use App\Models\Constant;
use App\Models\JenisPengujian;
use App\Models\Pengujian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * M3 (v2.1 Livewire): daftar pengujian sebagai component Livewire.
 * Filter/sort/paginate server-side; search debounce; filter persist di URL
 * ($queryString) supaya shareable & tidak hilang saat pindah aksi.
 * Logika query meniru persis PengujianController::index (satu sumber semantik),
 * aksi sync didelegasikan ke controller yang sama (pola VerifyBar).
 */
class PengujianList extends Component
{
    use WithPagination;

    public $group = Constant::PENGUJIAN;
    public string $search = '';
    public string $tanggal = '';
    public string $layanan = 'all';
    public string $status = 'all';
    public int $perPage = 25;

    public $message = null;
    public $messageType = 'success';

    protected $queryString = [
        'group',
        'search',
        'tanggal',
        'layanan',
        'status',
        'perPage' => ['except' => 25],
    ];

    protected $updatesQueryString = [
        'group', 'search', 'tanggal', 'layanan', 'status', 'perPage',
    ];

    public function mount(Request $request)
    {
        $this->group = $request->query('group', Constant::PENGUJIAN);
        $this->tanggal = (string) $request->query('tanggal', Carbon::today()->toDateString());
        $this->search = (string) $request->query('search', '');
        $this->layanan = (string) $request->query('layanan', 'all');
        $this->status = (string) $request->query('status', 'all');
        $pp = (int) $request->query('per_page', 25);
        $this->perPage = in_array($pp, [25, 50, 100], true) ? $pp : 25;
    }

    public function updated($propertyName)
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->tanggal = Carbon::today()->toDateString();
        $this->layanan = 'all';
        $this->status = 'all';
        $this->perPage = 25;
        $this->resetPage();
    }

    public function syncRow(string $id)
    {
        // Controller sync() memakai redirect()->back()->with(...). Di dalam request
        // Livewire, helper redirect() di-bind ke redirector Livewire yang (a) mengantrikan
        // effect navigasi penuh dan (b) memanggil skipRender() sehingga tanpa morph.
        // Untuk aksi ini kita ingin flash normal + morph: kembalikan redirector asli
        // Laravel selama pemanggilan, lalu pulihkan binding Livewire.
        $stack = \Livewire\Features\SupportRedirects\SupportRedirects::$redirectorCacheStack;
        $original = $stack ? end($stack) : null;
        if ($original) {
            if (method_exists($original, 'setSession')) {
                $original->setSession(app('session.store'));
            }
            app()->instance('redirect', $original);
        }

        $request = Request::create('/pengujian/sync', 'POST', ['id' => $id]);
        app(\App\Http\Controllers\PengujianController::class)->sync($request);

        if ($original) {
            app()->forgetInstance('redirect'); // pulihkan binding Livewire (closure bind)
        }

        $err = session('error');
        $this->message = $err ?: (session('success') ?: null);
        $this->messageType = $err ? 'error' : 'success';
    }

    public function render()
    {
        $tanggalFilter = $this->tanggal ?: Carbon::today()->toDateString();
        $group = $this->group;

        $baseQuery = Pengujian::with(['pendaftaran', 'kendaraan', 'dataPengujian'])
            ->whereHas('pendaftaran', function ($q) use ($tanggalFilter, $group) {
                $q->where('tanggal_uji', $tanggalFilter)
                    ->whereHas('jenisPengujian', function ($q2) use ($group) {
                        $q2->where('group', $group);
                    });
                if ($this->layanan !== 'all' && $this->layanan !== '') {
                    $q->where('jenis_pengujian_id', $this->layanan);
                }
            });

        if ($this->search !== '') {
            $search = $this->search;
            $baseQuery->whereHas('kendaraan', function ($kq) use ($search) {
                $kq->where('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('nomor_kendaraan', 'like', "%{$search}%")
                    ->orWhere('nomor_uji', 'like', "%{$search}%");
            });
        }

        $total = (clone $baseQuery)->count();
        $lulus = (clone $baseQuery)->where('hasil_pengujian', 2)->count();
        $tidakLulus = (clone $baseQuery)->where('hasil_pengujian', 1)->count();

        if ($this->status !== 'all') {
            if ($this->status === 'belum') {
                $baseQuery->whereNull('hasil_pengujian')
                    ->whereNull('pic_pra_uji')->whereNull('pic_uji_emisi')
                    ->whereNull('pic_uji_pit_lift')->whereNull('pic_uji_lampu')
                    ->whereNull('pic_uji_rem')->whereNull('pic_uji_kuncup')
                    ->whereNull('pic_uji_speedo');
            } elseif ($this->status === '3') {
                $baseQuery->whereNull('hasil_pengujian')
                    ->where(function ($q) {
                        $q->whereNotNull('pic_pra_uji')
                            ->orWhereNotNull('pic_uji_emisi')
                            ->orWhereNotNull('pic_uji_pit_lift')
                            ->orWhereNotNull('pic_uji_lampu')
                            ->orWhereNotNull('pic_uji_rem')
                            ->orWhereNotNull('pic_uji_kuncup')
                            ->orWhereNotNull('pic_uji_speedo');
                    });
            } elseif ($this->status === 'menunggu') {
                $baseQuery->whereNotNull('hasil_pengujian')
                    ->whereNull('pic_verifikator');
            } else {
                $baseQuery->where('hasil_pengujian', (int) $this->status);
            }
        }

        $pengujians = $baseQuery->orderBy('created_at', 'asc')
            ->paginate($this->perPage)
            ->withQueryString();

        $jenisPengujians = JenisPengujian::where('group', $group)->get();

        return view('livewire.pengujian-list', [
            'pengujians' => $pengujians,
            'total' => $total,
            'lulus' => $lulus,
            'tidakLulus' => $tidakLulus,
            'jenisPengujians' => $jenisPengujians,
            'tanggalFilter' => $tanggalFilter,
        ]);
    }
}
