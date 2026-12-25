@php
    $hum = function ($bytes) {
        if ($bytes === null || $bytes === 0) return '-';
        $u = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0; $v = (float) $bytes;
        while ($v >= 1024 && $i < count($u) - 1) { $v /= 1024; $i++; }
        return round($v, $v >= 100 ? 0 : 1) . ' ' . $u[$i];
    };
    $humKB = function ($kb) use ($hum) { return $hum(((int) $kb) * 1024); };
    $pctClass = function ($p) {
        if ($p === null) return 'bg-gray-300';
        return $p < 60 ? 'bg-green-500' : ($p <= 85 ? 'bg-amber-500' : 'bg-red-500');
    };
    $spark = function ($arr) {
        $n = count($arr);
        if ($n < 2) return '';
        $pts = [];
        foreach ($arr as $i => $v) {
            $x = round($i * (100 / ($n - 1)), 2);
            $y = round(100 - max(0, min(100, (float) $v)), 2);
            $pts[] = $x . ',' . $y;
        }
        return implode(' ', $pts);
    };
    $cpuPts = $spark($cpuHistory);
    $ramPts = $spark($ramHistory);
@endphp

<div class="p-3 md:p-4 max-w-full" wire:poll.10s.visible>

    {{-- ===== Header ===== --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">Monitor Server</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Pemakaian resource VPS secara real-time — refresh otomatis tiap 10 detik
                    (halt saat tab tidak aktif).
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-400" wire:loading wire:target="$refresh">memperbarui…</span>
                <span class="inline-flex items-center text-xs text-gray-500">
                    <span class="w-2 h-2 rounded-full bg-green-400 mr-1.5"></span>
                    {{ $ts }} WIB
                </span>
                <button type="button" wire:click="$refresh"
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
                <span class="text-[11px] text-gray-400">{{ $s['cpu']['cores'] }} core</span>
            </div>
            <p class="text-2xl font-bold {{ ($s['cpu']['pct'] ?? 0) >= 85 ? 'text-red-600' : 'text-gray-800' }}">
                {{ $s['cpu']['pct'] !== null ? $s['cpu']['pct'] . '%' : '-' }}
            </p>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-2 mb-3 overflow-hidden">
                <div class="h-full rounded-full {{ $pctClass($s['cpu']['pct']) }}" style="width: {{ $s['cpu']['pct'] ?? 0 }}%"></div>
            </div>
            @if ($cpuPts)
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-8 mb-2">
                    <polyline points="{{ $cpuPts }}" fill="none" stroke="#6366f1" stroke-width="2" vector-effect="non-scaling-stroke" />
                </svg>
            @endif
            <p class="text-xs text-gray-500">
                Load 1m/5m/15m: <b>{{ $s['cpu']['load1'] ?? '-' }} / {{ $s['cpu']['load5'] ?? '-' }} / {{ $s['cpu']['load15'] ?? '-' }}</b>
            </p>
        </div>

        {{-- RAM --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">Memori (RAM)</p>
                <span class="text-[11px] text-gray-400">{{ $humKB($s['mem']['total_kb']) }}</span>
            </div>
            <p class="text-2xl font-bold {{ $s['mem']['pct'] >= 85 ? 'text-red-600' : 'text-gray-800' }}">
                {{ $s['mem']['pct'] }}%
            </p>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-2 mb-3 overflow-hidden">
                <div class="h-full rounded-full {{ $pctClass($s['mem']['pct']) }}" style="width: {{ $s['mem']['pct'] }}%"></div>
            </div>
            @if ($ramPts)
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-8 mb-2">
                    <polyline points="{{ $ramPts }}" fill="none" stroke="#10b981" stroke-width="2" vector-effect="non-scaling-stroke" />
                </svg>
            @endif
            <p class="text-xs text-gray-500">
                Dipakai <b>{{ $humKB($s['mem']['used_kb']) }}</b> · tersedia {{ $humKB($s['mem']['avail_kb']) }}
                @if ($s['mem']['swap_total_kb'] > 0)
                    · swap {{ $s['mem']['swap_pct'] }}%
                @endif
            </p>
        </div>

        {{-- DISK --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">Disk</p>
                <span class="text-[11px] text-gray-400">{{ $hum($s['disk']['total']) }}</span>
            </div>
            <p class="text-2xl font-bold {{ $s['disk']['pct'] >= 85 ? 'text-red-600' : 'text-gray-800' }}">
                {{ $s['disk']['pct'] }}%
            </p>
            <div class="w-full h-2 bg-gray-100 rounded-full mt-2 mb-3 overflow-hidden">
                <div class="h-full rounded-full {{ $pctClass($s['disk']['pct']) }}" style="width: {{ $s['disk']['pct'] }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-6">
                Dipakai <b>{{ $hum($s['disk']['used']) }}</b> · bebas {{ $hum($s['disk']['free']) }}
            </p>
        </div>

        {{-- UPTIME --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase">Uptime</p>
                <span class="text-[11px] text-gray-400">{{ $s['app']['hostname'] }}</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $s['uptime']['label'] }}</p>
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
</div>
