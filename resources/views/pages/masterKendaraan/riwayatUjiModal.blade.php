{{-- PARTIAL modal Riwayat Uji — di-fetch AJAX oleh semua.blade.php (25 Des 2026).
     Ditutup via closeRiwayatUji() (tombol X / klik backdrop / Esc). --}}
@php
    $badge = function ($h) {
        $i = (int) $h;
        if ($i === 2) return ['bg-green-100 text-green-800', 'Lulus'];
        if ($i === 1) return ['bg-red-100 text-red-800', 'Tidak Lulus'];
        if ($i === 3) return ['bg-amber-100 text-amber-800', 'Dalam Proses'];
        return ['bg-gray-100 text-gray-600', 'Belum'];
    };
    $total = (int) ($ringkasan->total ?? 0);
@endphp

<div id="riwayatUjiModal" class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0,0,0,0.5);"
    onclick="if (event.target === this) closeRiwayatUji()">
    <div class="relative max-w-3xl mx-auto my-4 md:my-8 bg-white rounded-xl shadow-2xl">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-3 px-4 md:px-6 py-4 border-b border-gray-200">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Riwayat Uji — {{ $kendaraan->nomor_uji ?? '-' }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $kendaraan->nomor_kendaraan ?? '-' }} · {{ $kendaraan->nama_pemilik ?? '-' }}
                    @if ($kendaraan->keterangan_jenis_kendaraan)
                        · {{ $kendaraan->keterangan_jenis_kendaraan }}
                    @endif
                </p>
            </div>
            <button type="button" onclick="closeRiwayatUji()" class="text-gray-400 hover:text-gray-600 shrink-0" title="Tutup">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="px-4 md:px-6 py-4 space-y-4">

            {{-- Foto kendaraan (dari pengujian terakhir yang punya foto) --}}
            @if (count($fotoUrls))
                <div class="flex flex-wrap gap-3">
                    @foreach ($fotoUrls as $f)
                        <figure class="text-center">
                            <img src="{{ $f['url'] }}" alt="Foto {{ $f['label'] }}" loading="lazy"
                                class="w-20 h-20 md:w-24 md:h-24 object-cover rounded-lg border border-gray-200">
                            <figcaption class="text-[11px] text-gray-500 mt-1">{{ $f['label'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif

            {{-- Ringkasan --}}
            @if ($total > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-center">
                    <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Total Pengujian</p><p class="text-lg font-bold text-gray-800">{{ $total }}</p></div>
                    <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Lulus</p><p class="text-lg font-bold text-green-600">{{ (int) $ringkasan->lulus }}</p></div>
                    <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Tidak Lulus</p><p class="text-lg font-bold text-red-600">{{ (int) $ringkasan->tidak_lulus }}</p></div>
                    <div class="rounded-lg bg-gray-50 border border-gray-200 py-2"><p class="text-xs text-gray-500">Proses/Belum</p><p class="text-lg font-bold text-amber-600">{{ (int) $ringkasan->proses }}</p></div>
                </div>
            @endif

            {{-- Tabel riwayat --}}
            @if ($pengujians->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Tanggal Uji</th>
                                <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Jenis Layanan</th>
                                <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Hasil</th>
                                <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Verifikator</th>
                                <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Dicatat</th>
                                <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($pengujians as $p)
                                @php [$cls, $lbl] = $badge($p->hasil_pengujian); @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-2 py-2 text-sm whitespace-nowrap">{{ $p->tanggal_uji ? \Carbon\Carbon::parse($p->tanggal_uji)->translatedFormat('d M Y') : '-' }}</td>
                                    <td class="px-2 py-2 text-sm">{{ $p->jenis_layanan ?? '-' }}</td>
                                    <td class="px-2 py-2 text-sm text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">{{ $lbl }}</span></td>
                                    <td class="px-2 py-2 text-sm text-gray-600">{{ $p->nama_verifikator ?? '-' }}</td>
                                    <td class="px-2 py-2 text-sm text-gray-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }}</td>
                                    <td class="px-2 py-2 text-sm text-center">
                                        @menuPrivilege(12, 'view')
                                            <a href="{{ route('pengujian.show', $p->id) }}" class="text-blue-600 hover:text-blue-800" title="Detail pengujian">
                                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                        @endmenuPrivilege
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($total > $pengujians->count())
                    <p class="text-xs text-gray-400 text-center">Menampilkan {{ $pengujians->count() }} terbaru dari {{ $total }} record.</p>
                @endif
            @else
                <div class="rounded-lg bg-gray-50 border border-gray-200 px-4 py-6 text-center text-sm text-gray-500">
                    Belum ada riwayat pengujian untuk kendaraan ini.
                    <br><span class="text-xs text-gray-400">Record akan muncul setelah kendaraan menyelesaikan pengujian (Pendaftaran → Pengujian).</span>
                </div>
            @endif
        </div>
    </div>
</div>
