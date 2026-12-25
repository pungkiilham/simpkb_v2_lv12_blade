@extends('layouts.admin')

@section('content')
<div class="p-3 md:p-4 max-w-full" id="rootMonitor"
     data-is-today="{{ $isToday ? '1' : '0' }}"
     data-data-url="{{ route('monitor.server.data') }}">

    {{-- ===== Header ===== --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">Monitor Server</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Pemakaian resource VPS secara real-time — refresh otomatis tiap 10 detik.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-400 hidden" id="refreshHint">memperbarui…</span>
                <span class="inline-flex items-center text-xs text-gray-500">
                    <span class="w-2 h-2 rounded-full bg-green-400 mr-1.5"></span>
                    <span data-bind="ts">{{ $d['ts'] }}</span> WIB
                </span>
                <button type="button" onclick="refreshMonitor()"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg hover:from-indigo-600 hover:to-indigo-700 shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Refresh
                </button>
            </div>
        </div>
    </div>

    {{-- ===== Kartu utama ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 md:gap-4 mb-4">

        {{-- CPU --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">CPU</p>
                <span class="text-[11px] text-gray-400"><span data-bind="cpu.cores">{{ $d['cpu']['cores'] }}</span> core</span>
            </div>
            <p class="text-2xl font-bold text-gray-800" data-bind="cpu.pct">{{ $d['cpu']['pct'] }}</p>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-2 mb-3 overflow-hidden">
                <div class="h-full rounded-full bg-green-500" data-bar="cpu" style="width: {{ $d['cpu']['pct_num'] }}%"></div>
            </div>
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-8 mb-2">
                <polyline id="sparkCpu" points="{{ $d['spark']['cpu'] }}" fill="none" stroke="#6366f1" stroke-width="2" vector-effect="non-scaling-stroke" />
            </svg>
            <p class="text-xs text-gray-500">
                Load 1m/5m/15m: <b data-bind="cpu.load">{{ $d['cpu']['load'] }}</b>
            </p>
        </div>

        {{-- RAM --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">Memori (RAM)</p>
            </div>
            <p class="text-2xl font-bold text-gray-800" data-bind="mem.pct">{{ $d['mem']['pct'] }}</p>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-2 mb-3 overflow-hidden">
                <div class="h-full rounded-full bg-green-500" data-bar="mem" style="width: {{ $d['mem']['pct_num'] }}%"></div>
            </div>
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-8 mb-2">
                <polyline id="sparkRam" points="{{ $d['spark']['ram'] }}" fill="none" stroke="#10b981" stroke-width="2" vector-effect="non-scaling-stroke" />
            </svg>
            <p class="text-xs text-gray-500" data-bind="mem.detail">{{ $d['mem']['detail'] }}</p>
        </div>

        {{-- DISK --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">Disk</p>
            </div>
            <p class="text-2xl font-bold text-gray-800" data-bind="disk.pct">{{ $d['disk']['pct'] }}</p>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-2 mb-3 overflow-hidden">
                <div class="h-full rounded-full bg-green-500" data-bar="disk" style="width: {{ $d['disk']['pct_num'] }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-6" data-bind="disk.detail">{{ $d['disk']['detail'] }}</p>
        </div>

        {{-- UPTIME --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">Uptime</p>
                <span class="text-[11px] text-gray-400">{{ $s['app']['hostname'] }}</span>
            </div>
            <p class="text-2xl font-bold text-gray-800" data-bind="uptime.label">{{ $d['uptime']['label'] }}</p>
            <p class="text-xs text-gray-500 mt-6">
                {{ $s['app']['os'] }}<br>
                PHP {{ $s['app']['php'] }} · Laravel {{ $s['app']['laravel'] }}
            </p>
        </div>
    </div>

    {{-- ===== Kartu sekunder ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 md:gap-4">

        {{-- MySQL --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">MySQL</p>
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Versi</dt><dd class="font-medium text-gray-800">{{ $s['mysql']['version'] ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Koneksi aktif</dt><dd class="font-medium text-gray-800">{{ $s['mysql']['threads'] ?? '-' }}{{ $s['mysql']['max_conn'] ? ' / ' . $s['mysql']['max_conn'] : '' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Ukuran DB <span class="text-[10px]">({{ $s['app']['db'] }})</span></dt><dd class="font-medium text-gray-800">{{ $s['mysql']['db_size_mb'] !== null ? $s['mysql']['db_size_mb'] . ' MB' : '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Jumlah tabel</dt><dd class="font-medium text-gray-800">{{ $s['mysql']['tables'] ?? '-' }}</dd></div>
            </dl>
            @if ($s['mysql']['note'])
                <p class="text-[11px] text-gray-400 mt-2">{{ $s['mysql']['note'] }}</p>
            @endif
        </div>

        {{-- OPcache --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">OPcache</p>
            @if ($s['opcache']['available'])
                <dl class="space-y-1.5 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Terpakai</dt><dd class="font-medium text-gray-800">{{ $s['opcache']['used_mb'] ?? '-' }} MB</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Bebas</dt><dd class="font-medium text-gray-800">{{ $s['opcache']['free_mb'] ?? '-' }} MB</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Hit rate</dt><dd class="font-medium text-gray-800">{{ $s['opcache']['hit_rate'] !== null ? $s['opcache']['hit_rate'] . '%' : '-' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Script di-cache</dt><dd class="font-medium text-gray-800">{{ $s['opcache']['cached_scripts'] ?? '-' }}</dd></div>
                </dl>
            @else
                <p class="text-sm text-gray-400">tidak tersedia / nonaktif</p>
            @endif
        </div>

        {{-- Queue --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Queue</p>
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Pending</dt><dd class="font-medium {{ $s['queue']['pending'] > 50 ? 'text-amber-600' : 'text-gray-800' }}">{{ $s['queue']['pending'] }}</dd></div>
                @foreach ($s['queue']['by_queue'] as $q => $c)
                    <div class="flex justify-between"><dt class="text-gray-500 pl-2">— {{ $q }}</dt><dd class="font-medium text-gray-800">{{ $c }}</dd></div>
                @endforeach
                <div class="flex justify-between"><dt class="text-gray-500">Gagal (failed)</dt><dd class="font-medium {{ $s['queue']['failed'] > 0 ? 'text-red-600' : 'text-gray-800' }}">{{ $s['queue']['failed'] }}</dd></div>
            </dl>
            @if ($s['queue']['note'])
                <p class="text-[11px] text-gray-400 mt-2">{{ $s['queue']['note'] }}</p>
            @endif
        </div>

        {{-- Aplikasi --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Aplikasi</p>
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Environment</dt><dd class="font-medium text-gray-800">{{ $s['app']['env'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Database</dt><dd class="font-medium text-gray-800">{{ $s['app']['db'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Laravel</dt><dd class="font-medium text-gray-800">{{ $s['app']['laravel'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">PHP</dt><dd class="font-medium text-gray-800">{{ $s['app']['php'] }}</dd></div>
            </dl>
            <p class="text-[11px] text-gray-400 mt-2">Hanya tampilan — tidak ada kontrol server dari halaman ini.</p>
        </div>
    </div>

    {{-- ===== Histori Harian (log per menit) ===== --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mt-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-4">
            <div>
                <h2 class="text-base md:text-lg font-bold text-gray-800">Histori Pemakaian — per menit</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Tercatat otomatis tiap menit (cron) · retensi 90 hari
                    @if ($d['summary']) · <b id="histN">{{ $d['summary']['n'] }}</b> sampel @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('monitor.server', ['tanggal' => $prev]) }}"
                    class="px-2.5 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50" title="Hari sebelumnya">‹</a>
                <input type="date" value="{{ $d['tanggal'] }}" max="{{ now()->format('Y-m-d') }}"
                    onchange="window.location.search = this.value ? '?tanggal=' + this.value : ''"
                    class="text-sm border border-gray-300 rounded-lg py-1.5 px-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                @if ($next)
                    <a href="{{ route('monitor.server', ['tanggal' => $next]) }}"
                        class="px-2.5 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50" title="Hari berikutnya">›</a>
                @else
                    <span class="px-2.5 py-1.5 text-sm border border-gray-200 rounded-lg text-gray-300">›</span>
                @endif
                <a href="{{ route('monitor.server.export', ['tanggal' => $d['tanggal']]) }}"
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    CSV
                </a>
            </div>
        </div>

        @if ($d['today'] && $d['summary'])
            {{-- Ringkasan hari --}}
            <div class="grid grid-cols-2 md:grid-cols-6 gap-2 mb-4 text-center">
                <div class="rounded-lg bg-gray-50 py-2 px-1"><p class="text-[11px] text-gray-500">CPU rata²</p><p class="text-sm font-bold text-indigo-600" data-bind="summary.avg_cpu">{{ $d['summary']['avg_cpu'] }}</p></div>
                <div class="rounded-lg bg-gray-50 py-2 px-1"><p class="text-[11px] text-gray-500">CPU puncak</p><p class="text-sm font-bold text-red-600" data-bind="summary.max_cpu">{{ $d['summary']['max_cpu'] }}</p></div>
                <div class="rounded-lg bg-gray-50 py-2 px-1"><p class="text-[11px] text-gray-500">RAM rata²</p><p class="text-sm font-bold text-emerald-600" data-bind="summary.avg_ram">{{ $d['summary']['avg_ram'] }}</p></div>
                <div class="rounded-lg bg-gray-50 py-2 px-1"><p class="text-[11px] text-gray-500">RAM puncak</p><p class="text-sm font-bold text-amber-600" data-bind="summary.max_ram">{{ $d['summary']['max_ram'] }}</p></div>
                <div class="rounded-lg bg-gray-50 py-2 px-1"><p class="text-[11px] text-gray-500">Sesi rata²</p><p class="text-sm font-bold text-gray-700" data-bind="summary.avg_ses">{{ $d['summary']['avg_ses'] }}</p></div>
                <div class="rounded-lg bg-gray-50 py-2 px-1"><p class="text-[11px] text-gray-500">Sesi puncak</p><p class="text-sm font-bold text-gray-700" data-bind="summary.max_ses">{{ $d['summary']['max_ses'] }}</p></div>
            </div>

            {{-- Grafik CPU% & RAM% --}}
            <div class="mb-1">
                <div class="flex items-center gap-4 text-xs text-gray-600 mb-1">
                    <span class="font-semibold text-gray-700">CPU &amp; RAM (%)</span>
                    <span class="inline-flex items-center"><span class="w-3 h-0.5 bg-indigo-500 mr-1"></span> CPU</span>
                    <span class="inline-flex items-center"><span class="w-3 h-0.5 bg-emerald-500 mr-1"></span> RAM</span>
                </div>
                <div class="flex">
                    <div class="flex flex-col justify-between text-[10px] text-gray-400 pr-1 text-right" style="height: 12rem;">
                        <span>100</span><span>75</span><span>50</span><span>25</span><span>0</span>
                    </div>
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full flex-1 border-b border-l border-gray-200" style="height: 12rem;">
                        <line x1="0" y1="25" x2="100" y2="25" stroke="#f3f4f6" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <line x1="0" y1="50" x2="100" y2="50" stroke="#f3f4f6" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <line x1="0" y1="75" x2="100" y2="75" stroke="#f3f4f6" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <polyline id="histCpu" points="{{ $d['today']['cpu'] }}" fill="none" stroke="#6366f1" stroke-width="2" vector-effect="non-scaling-stroke" />
                        <polyline id="histRam" points="{{ $d['today']['ram'] }}" fill="none" stroke="#10b981" stroke-width="2" vector-effect="non-scaling-stroke" />
                    </svg>
                </div>
                <div class="flex justify-between text-[10px] text-gray-400 pl-6">
                    <span id="histX1">{{ $d['today']['x1'] }}</span><span id="histX2">{{ $d['today']['x2'] }}</span><span id="histX3">{{ $d['today']['x3'] }}</span>
                </div>
            </div>

            {{-- Grafik Sesi aktif (traffic user) --}}
            <div class="mt-4">
                <div class="flex items-center gap-4 text-xs text-gray-600 mb-1">
                    <span class="font-semibold text-gray-700">Sesi aktif user (15 menit terakhir)</span>
                    <span class="inline-flex items-center"><span class="w-3 h-0.5 bg-amber-500 mr-1"></span> maks <span id="histSesMax">{{ $d['today']['sesMax'] }}</span></span>
                </div>
                <div class="flex">
                    <div class="flex flex-col justify-between text-[10px] text-gray-400 pr-1 text-right" style="height: 8rem;">
                        <span id="histSesAxisTop">{{ $d['today']['sesMax'] }}</span><span>0</span>
                    </div>
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full flex-1 border-b border-l border-gray-200" style="height: 8rem;">
                        <line x1="0" y1="50" x2="100" y2="50" stroke="#f3f4f6" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <polyline id="histSes" points="{{ $d['today']['ses'] }}" fill="none" stroke="#f59e0b" stroke-width="2" vector-effect="non-scaling-stroke" />
                    </svg>
                </div>
                <div class="flex justify-between text-[10px] text-gray-400 pl-6">
                    <span>{{ $d['today']['x1'] }}</span><span>{{ $d['today']['x2'] }}</span><span>{{ $d['today']['x3'] }}</span>
                </div>
            </div>
        @else
            <div class="rounded-lg bg-gray-50 border border-gray-200 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada data log untuk tanggal {{ \Carbon\Carbon::parse($d['tanggal'])->translatedFormat('d F Y') }}.
                <br><span class="text-xs text-gray-400">Sampler cron tercatat tiap menit — data akan muncul seiring waktu.</span>
            </div>
        @endif
    </div>
</div>

<script>
(function () {
    var root = document.getElementById('rootMonitor');
    if (!root) return;
    var DATA_URL = root.getAttribute('data-data-url');
    var IS_TODAY = root.getAttribute('data-is-today') === '1';

    function setBind(path, value) {
        if (value === undefined || value === null) return;
        var el = document.querySelector('[data-bind="' + path + '"]');
        if (el) el.textContent = value;
    }
    function setBar(name, pct) {
        var el = document.querySelector('[data-bar="' + name + '"]');
        if (!el) return;
        var p = Math.max(0, Math.min(100, Number(pct) || 0));
        el.style.width = p + '%';
        el.className = 'h-full rounded-full ' + (p < 60 ? 'bg-green-500' : (p <= 85 ? 'bg-amber-500' : 'bg-red-500'));
    }
    function setPts(id, pts) {
        var el = document.getElementById(id);
        if (el && pts) el.setAttribute('points', pts);
    }

    window.refreshMonitor = async function () {
        var hint = document.getElementById('refreshHint');
        if (hint) hint.classList.remove('hidden');
        try {
            var r = await fetch(DATA_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            if (!r.ok) return;
            var d = await r.json();

            setBind('ts', d.ts);
            setBind('cpu.pct', d.cpu.pct); setBar('cpu', d.cpu.pct_num);
            setBind('cpu.load', d.cpu.load); setBind('cpu.cores', d.cpu.cores);
            setBind('mem.pct', d.mem.pct); setBar('mem', d.mem.pct_num); setBind('mem.detail', d.mem.detail);
            setBind('disk.pct', d.disk.pct); setBar('disk', d.disk.pct_num); setBind('disk.detail', d.disk.detail);
            setBind('uptime.label', d.uptime.label);

            setPts('sparkCpu', d.spark.cpu);
            setPts('sparkRam', d.spark.ram);

            if (IS_TODAY && d.today && d.summary) {
                setPts('histCpu', d.today.cpu);
                setPts('histRam', d.today.ram);
                setPts('histSes', d.today.ses);
                setBind('histSesMax', d.today.sesMax);
                var ax = document.getElementById('histSesAxisTop'); if (ax) ax.textContent = d.today.sesMax;
                var x1 = document.getElementById('histX1'), x2 = document.getElementById('histX2'), x3 = document.getElementById('histX3');
                if (x1) x1.textContent = d.today.x1;
                if (x2) x2.textContent = d.today.x2;
                if (x3) x3.textContent = d.today.x3;
                setBind('summary.avg_cpu', d.summary.avg_cpu);
                setBind('summary.max_cpu', d.summary.max_cpu);
                setBind('summary.avg_ram', d.summary.avg_ram);
                setBind('summary.max_ram', d.summary.max_ram);
                setBind('summary.avg_ses', d.summary.avg_ses);
                setBind('summary.max_ses', d.summary.max_ses);
                var hn = document.getElementById('histN'); if (hn) hn.textContent = d.summary.n;
            }
        } catch (e) {
            /* diem aja — polling berikutnya coba lagi */
        } finally {
            if (hint) hint.classList.add('hidden');
        }
    };

    setInterval(function () { window.refreshMonitor(); }, 10000);
})();
</script>
@endsection
