@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2 flex-shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-.867 12.142A2 2 0 0117.138 21H7.262a2 2 0 01-1.995-1.858L4 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">History BLUE</h1>
                        <p class="text-sm text-gray-500 mt-0.5">Riwayat data uji registry BLUE — data aktif &amp; arsip (read-only)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info arsip -->
        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3 md:p-4 mb-4">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-xs md:text-sm text-indigo-800 leading-relaxed">
                    Sejak <b>28 Des 2026</b> baris <code class="bg-indigo-100 px-1 rounded">datapengujian</code> yang lebih lama
                    diarsipkan ke <code class="bg-indigo-100 px-1 rounded">datapengujian_arsip</code> agar aplikasi BLUE
                    (koneksi langsung port 3306) tidak menarik payload ~99 MB per load. <b>Data lama tidak hilang</b> —
                    seluruhnya tetap tampil di halaman ini dengan badge <span class="font-semibold">ARSIP</span>.
                </p>
            </div>
        </div>

        <!-- Kartu ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 flex items-center gap-3">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Data Aktif (di BLUE)</p>
                    <p class="text-xl font-bold text-gray-800">{{ number_format($jumlahAktif) }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 flex items-center gap-3">
                <div class="p-2 bg-indigo-100 rounded-lg">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Terarsip</p>
                    <p class="text-xl font-bold text-gray-800">{{ number_format($jumlahArsip) }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 flex items-center gap-3">
                <div class="p-2 bg-amber-100 rounded-lg">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Terakhir Diarsipkan</p>
                    <p class="text-sm font-bold text-gray-800">
                        {{ $terakhirDiarsip ? \Illuminate\Support\Carbon::parse($terakhirDiarsip)->format('d/m/Y H:i') : '—' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <form method="GET" action="{{ route('history.blue') }}" class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="grid grid-cols-2 md:grid-cols-6 gap-3 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tgl Uji Mulai</label>
                    <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tgl Uji Sampai</label>
                    <input type="date" name="tgl_sampai" value="{{ request('tgl_sampai') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Nouji / nama / nopol"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumber</label>
                    <select name="sumber"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="semua" {{ $sumber === 'semua' ? 'selected' : '' }}>Semua</option>
                        <option value="aktif" {{ $sumber === 'aktif' ? 'selected' : '' }}>Hanya Aktif</option>
                        <option value="arsip" {{ $sumber === 'arsip' ? 'selected' : '' }}>Hanya Arsip</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        Filter
                    </button>
                    @if (request()->hasAny(['tgl_mulai', 'tgl_sampai', 'cari', 'status', 'sumber']))
                        <a href="{{ route('history.blue') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Tabel -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            @if ($pager->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-.867 12.142A2 2 0 0117.138 21H7.262a2 2 0 01-1.995-1.858L4 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <p class="text-gray-500">Tidak ada data yang cocok dengan filter.</p>
                </div>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">No</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Sumber</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Tgl Uji</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nouji</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Registrasi</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Merek / Tipe</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Jenis</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">Status</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Diarsipkan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($pager as $index => $r)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                            {{ ($pager->currentPage() - 1) * $pager->perPage() + $index + 1 }}
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            @if ($r->sumber === 'aktif')
                                                <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">AKTIF</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-200 text-gray-700">ARSIP</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                            {{ $r->tgluji_parsed ? \Illuminate\Support\Carbon::parse($r->tgluji_parsed)->format('d/m/Y') : ($r->tgluji ?: '—') }}
                                        </td>
                                        <td class="px-3 md:px-4 py-3 text-sm font-mono text-gray-900">{{ $r->nouji ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->noregistrasikendaraan ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-700">{{ $r->nama ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-700">{{ trim(($r->merek ?? '') . ' / ' . ($r->tipe ?? ''), ' /') ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->jenis ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700">{{ $r->statuspenerbitan ?: '—' }}</span>
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                            {{ $r->diarsipkan_pada ? \Illuminate\Support\Carbon::parse($r->diarsipkan_pada)->format('d/m/Y H:i') : '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($pager->hasPages())
                    <div class="mt-4 border-t pt-4">
                        {{ $pager->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>
@endsection