@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $pageTitle }}</h1>
                        <p class="text-sm text-gray-600 mt-1">Total: <span class="font-medium">{{ $total }}
                                Kendaraan</span></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ URL::to('/') }}/pendaftaran"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('listcetakulang') }}"
                class="flex flex-col md:flex-row flex-wrap gap-2 mb-4 items-end">

                {{-- Tanggal --}}
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggalFilter }}"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                {{-- Jenis Layanan --}}
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Jenis Layanan</label>
                    <select name="layanan"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all">Semua Layanan</option>
                        @foreach ($jenisPengujians as $jenis)
                            <option value="{{ $jenis->id }}"
                                {{ request('layanan') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Status</label>
                    <select name="status"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all">Semua Status</option>
                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum</option>
                        <option value="3" {{ request('status') === '3' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="flex flex-col gap-1 flex-1 min-w-[180px]">
                    <label class="text-xs text-gray-500 font-medium">Cari</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Nama, No. Pol, No. Uji..."
                            class="w-full pl-10 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                    Filter
                </button>
                <a href="{{ route('listcetakulang') }}"
                    class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                    Reset
                </a>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto -mx-3 md:-mx-4">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    No</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">
                                    Nama Pemilik</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    No. Pol / Uji</th>
                                <th
                                    class="hidden md:table-cell px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Jenis Kendaraan</th>
                                <th
                                    class="hidden lg:table-cell px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Jenis Layanan</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Status</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($pengujians as $i => $p)
                                @php
                                    $kendaraan = optional($p->kendaraan);
                                    $pendaftaran = optional($p->pendaftaran);
                                    $jenisLayanan = optional($pendaftaran->jenisPengujian);
                                    $jenisKendaraan = optional($pendaftaran->jenisKendaraan);
                                    $hasil = $p->hasil_pengujian;
                                    $hasPic = $p->pic_pra_uji || $p->pic_uji_emisi || $p->pic_uji_pit_lift ||
                                              $p->pic_uji_lampu || $p->pic_uji_rem || $p->pic_uji_kuncup || $p->pic_uji_speedo;
                                    $isDone = $hasil === 2 || $hasil === 1;
                                    $isInProgress = !$isDone && $hasPic;
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ $pengujians->firstItem() + $i }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-gray-900 font-medium">
                                        {{ $kendaraan->nama_pemilik ?? '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-gray-900">
                                        <div class="flex flex-col space-y-1 text-center">
                                            <span>{{ $kendaraan->nomor_kendaraan ?? '-' }}</span>
                                            <span class="text-gray-500">{{ $kendaraan->nomor_uji ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="hidden md:table-cell px-2 py-2 text-sm text-gray-900 text-center">
                                        {{ $jenisKendaraan->name ?? '-' }}
                                    </td>
                                    <td class="hidden lg:table-cell px-2 py-2 text-sm text-gray-900 text-center">
                                        {{ $jenisLayanan->name ?? '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        @if ($hasil === 2)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Selesai</span>
                                        @elseif ($isInProgress)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Berlangsung</span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Belum</span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        <div class="flex justify-center items-center space-x-2">
                                            @if (!$isDone)
                                                {{-- Belum / berlangsung: tombol edit --}}
                                                @menuPrivilege(16, 'edit')
                                                <a href="{{ route('cetakulang.edit', $p->id) }}"
                                                    class="text-emerald-600 hover:text-emerald-800" title="Edit / Proses">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                                @endmenuPrivilege
                                            @else
                                                {{-- Selesai: tombol lihat --}}
                                                <a href="{{ route('pengujian.show', $p->id) }}?group={{ \App\Models\Constant::CETAK_ULANG }}"
                                                    class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                                {{-- Cetak sertifikat --}}
                                                @if($hasil === 2)
                                                    <a href="{{ route('pengujian.sync') }}"
                                                        onclick="event.preventDefault(); confirmSync('{{ $p->id }}')"
                                                        class="text-orange-600 hover:text-orange-800" title="Sinkron / Cetak">
                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                                        </svg>
                                                    </a>
                                                    <form id="sync-form-{{ $p->id }}" action="{{ route('pengujian.sync') }}"
                                                        method="POST" style="display:none;">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $p->id }}">
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-400 text-sm">
                                        Tidak ada data untuk tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if ($pengujians->hasPages())
                <div class="mt-4 px-2">
                    {{ $pengujians->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function confirmSync(id) {
            if (confirm('Apakah Anda yakin ingin sinkron data pengujian ini?')) {
                const form = document.getElementById('sync-form-' + id);
                if (form) form.submit();
            }
        }
    </script>
@endsection
