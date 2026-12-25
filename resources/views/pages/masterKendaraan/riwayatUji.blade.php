@extends('layouts.admin')

@section('content')
@php
    $badge = function ($h) {
        $i = (int) $h;
        if ($i === 2) return ['bg-green-100 text-green-800', 'Lulus'];
        if ($i === 1) return ['bg-red-100 text-red-800', 'Tidak Lulus'];
        if ($i === 3) return ['bg-amber-100 text-amber-800', 'Dalam Proses'];
        return ['bg-gray-100 text-gray-600', 'Belum'];
    };
@endphp

<div class="p-3 md:p-4 max-w-full">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">Riwayat Uji Kendaraan</h1>
                <p class="text-sm text-gray-600 mt-1">Semua record pengujian &amp; hasilnya untuk kendaraan ini — urut terbaru.</p>
            </div>
            <a href="{{ route('kendaraan.index') }}"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Semua Kendaraan
            </a>
        </div>
    </div>

    {{-- Kartu kendaraan --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
            <div><span class="text-gray-500">Nomor Uji</span><p class="font-mono font-medium text-gray-800">{{ $kendaraan->nomor_uji ?? '-' }}</p></div>
            <div><span class="text-gray-500">Nomor Kendaraan</span><p class="font-medium text-gray-800">{{ $kendaraan->nomor_kendaraan ?? '-' }}</p></div>
            <div><span class="text-gray-500">Nama Pemilik</span><p class="font-medium text-gray-800">{{ $kendaraan->nama_pemilik ?? '-' }}</p></div>
            <div><span class="text-gray-500">Jenis</span><p class="font-medium text-gray-800">{{ $kendaraan->keterangan_jenis_kendaraan ?: trim(($kendaraan->merk ?? '') . ' ' . ($kendaraan->tipe ?? '')) ?: '-' }}</p></div>
            <div><span class="text-gray-500">Kabupaten</span><p class="font-medium text-gray-800">{{ $kendaraan->kabupaten ?? '-' }}</p></div>
            <div><span class="text-gray-500">Status</span><p class="font-medium text-gray-800">{{ $kendaraan->status ?? '-' }}</p></div>
            <div><span class="text-gray-500">Mati Uji</span><p class="font-medium text-gray-800">{{ $kendaraan->tanggal_mati_uji ? \Carbon\Carbon::parse($kendaraan->tanggal_mati_uji)->translatedFormat('d M Y') : '-' }}</p></div>
        </div>
    </div>

    {{-- Kartu gabungan: Foto pengujian terakhir (kiri, grid 2x2) + Summary riwayat (kanan) --}}
    @php $adaFoto = count($fotoUrls) > 0; @endphp
    @if ($adaFoto || (int) ($ringkasan->total ?? 0) > 0)
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="grid md:grid-cols-2 gap-4 items-center">
                @if ($adaFoto)
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Foto Pengujian Terakhir</p>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($fotoUrls as $f)
                                <figure>
                                    <img src="{{ $f['url'] }}" alt="Foto {{ $f['label'] }}" loading="lazy"
                                        class="w-full h-24 md:h-28 object-cover rounded-lg border border-gray-200">
                                    <figcaption class="text-[11px] text-gray-500 mt-0.5 text-center">{{ $f['label'] }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if ((int) ($ringkasan->total ?? 0) > 0)
                    <div class="{{ $adaFoto ? '' : 'md:col-span-2' }}">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Summary Riwayat</p>
                        <div class="grid grid-cols-2 {{ $adaFoto ? '' : 'md:grid-cols-4' }} gap-2 text-center">
                            <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Total Pengujian</p><p class="text-lg font-bold text-gray-800">{{ (int) $ringkasan->total }}</p></div>
                            <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Lulus</p><p class="text-lg font-bold text-green-600">{{ (int) $ringkasan->lulus }}</p></div>
                            <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Tidak Lulus</p><p class="text-lg font-bold text-red-600">{{ (int) $ringkasan->tidak_lulus }}</p></div>
                            <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Proses/Belum</p><p class="text-lg font-bold text-amber-600">{{ (int) $ringkasan->proses }}</p></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Tabel riwayat --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        @if ($pengujians->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center w-10">No</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Tanggal Uji</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Jenis Layanan</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Hasil</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Verifikator</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Dicatat</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($pengujians as $i => $p)
                            @php [$cls, $lbl] = $badge($p->hasil_pengujian); @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-2 py-2 text-sm text-center text-gray-500">{{ $pengujians->firstItem() + $i }}</td>
                                <td class="px-2 py-2 text-sm whitespace-nowrap">{{ $p->tanggal_uji ? \Carbon\Carbon::parse($p->tanggal_uji)->translatedFormat('d M Y') : '-' }}</td>
                                <td class="px-2 py-2 text-sm">{{ $p->jenis_layanan ?? '-' }}</td>
                                <td class="px-2 py-2 text-sm text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">{{ $lbl }}</span></td>
                                <td class="px-2 py-2 text-sm text-gray-600">{{ $p->nama_verifikator ?? '-' }}</td>
                                <td class="px-2 py-2 text-sm text-gray-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="px-2 py-2 text-sm text-center">
                                    @menuPrivilege(12, 'view')
                                        <button type="button" onclick="openPreviewHasil('{{ $p->id }}')"
                                            class="text-blue-600 hover:text-blue-800" title="Preview Hasil Uji">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    @endmenuPrivilege
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-sm text-gray-500">{{ $pengujians->links() }}</div>
        @else
            <div class="rounded-lg bg-gray-50 border border-gray-200 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada riwayat pengujian untuk kendaraan ini.
                <br><span class="text-xs text-gray-400">Record akan muncul setelah kendaraan menyelesaikan pengujian (Pendaftaran → Pengujian).</span>
            </div>
        @endif
    </div>
</div>

{{-- Root popup Preview Hasil Uji (fetch partial per pengujian) --}}
<div id="previewHasilRoot"></div>
<script>
    function openPreviewHasil(id) {
        var root = document.getElementById('previewHasilRoot');
        root.innerHTML = '<div class="fixed inset-0 z-50 flex items-center justify-center" style="background-color:rgba(0,0,0,.5);"><div class="bg-white rounded-lg px-6 py-4 text-sm text-gray-600 shadow-xl">Memuat hasil uji…</div></div>';
        document.body.style.overflow = 'hidden';
        fetch('{{ url("pengujian") }}/' + encodeURIComponent(id) + '/preview-hasil', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin'
        })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
            .then(function (html) { root.innerHTML = html; })
            .catch(function () {
                root.innerHTML = '<div class="fixed inset-0 z-50 flex items-center justify-center" style="background-color:rgba(0,0,0,.5);"><div class="bg-white rounded-lg px-6 py-4 text-sm text-red-600 shadow-xl">Gagal memuat hasil uji.</div></div>';
            });
    }
    function closePreviewHasil() {
        document.getElementById('previewHasilRoot').innerHTML = '';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePreviewHasil(); });
</script>
@endsection
