{{-- PARTIAL modal Preview Hasil Uji — di-fetch AJAX dari halaman Riwayat Uji
     per kendaraan (25 Des 2026). Ditutup via closePreviewHasil() (X/backdrop/Esc).
     Tetap preview ringkas — data lengkap tetap di halaman pengujian. --}}
@php
    $badge = function ($h) {
        if ($h === null || $h === '') {
            return ['bg-gray-100 text-gray-400', '—'];
        }
        $i = (int) $h;
        if ($i === 2) return ['bg-green-100 text-green-800', 'Lulus'];
        if ($i === 1) return ['bg-red-100 text-red-800', 'Tidak Lulus'];
        if ($i === 3) return ['bg-amber-100 text-amber-800', 'Dalam Proses'];
        return ['bg-gray-100 text-gray-600', 'Belum'];
    };
    [$clsAkhir, $lblAkhir] = $badge($p->hasil_pengujian);
    $subUji = [
        ['Pra Uji', $badge($p->hasil_pra_uji)],
        ['Emisi', $badge($p->hasil_uji_emisi)],
        ['Pit Lift', $badge($p->hasil_uji_pit_lift)],
        ['Lampu', $badge($p->hasil_uji_lampu)],
        ['Rem', $badge($p->hasil_uji_rem)],
        ['Kincup', $badge($p->hasil_uji_kuncup)],
        ['Speedo', $badge($p->hasil_uji_speedo)],
    ];
    $angka = array_filter([
        'Bensin CO' => $p->emisi_bensin_co !== null && $p->emisi_bensin_co !== '' ? $p->emisi_bensin_co . ' %' : null,
        'Bensin HC' => $p->emisi_bensin_hc !== null && $p->emisi_bensin_hc !== '' ? $p->emisi_bensin_hc . ' ppm' : null,
        'Diesel' => $p->emisi_diesel !== null && $p->emisi_diesel !== '' ? $p->emisi_diesel . ' %' : null,
        'Kecepatan' => $p->kecepatan !== null && $p->kecepatan !== '' ? $p->kecepatan . ' km/j' : null,
        'Lebar Kincup' => $p->lebar_kuncup !== null && $p->lebar_kuncup !== '' ? $p->lebar_kuncup . ' mm/m' : null,
    ]);

    // Daya Rem: format baru (L/R per sumbu) dengan fallback format lama (satu nilai per sumbu)
    $roman = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V'];
    $remRows = [];
    $remPair = false;
    for ($n = 1; $n <= 5; $n++) {
        $l = trim((string) ($p->{'daya_rem_s' . $n . '_l'} ?? ''));
        $r = trim((string) ($p->{'daya_rem_s' . $n . '_r'} ?? ''));
        if ($l === '' && $r === '') {
            $lama = trim((string) ($p->{'daya_rem_sumbu_' . $n} ?? ''));
            if ($lama !== '') {
                $remRows[] = ['Sumbu ' . $roman[$n], $lama];
            }
            continue;
        }
        $remPair = true;
        $remRows[] = ['Sumbu ' . $roman[$n], ($l !== '' && $r !== '') ? $l . ' / ' . $r : ($l !== '' ? $l : $r)];
    }
    $pl = trim((string) ($p->daya_rem_parkir_l ?? ''));
    $pr = trim((string) ($p->daya_rem_parkir_r ?? ''));
    if ($pl === '' && $pr === '') {
        $lamaParkir = trim((string) ($p->daya_rem_sumbu_parkir ?? ''));
        if ($lamaParkir !== '') {
            $remRows[] = ['Parkir', $lamaParkir];
        }
    } else {
        $remPair = true;
        $remRows[] = ['Parkir', ($pl !== '' && $pr !== '') ? $pl . ' / ' . $pr : ($pl !== '' ? $pl : $pr)];
    }
@endphp

<div id="previewHasilModal" class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0,0,0,0.5);"
    onclick="if (event.target.id === 'previewHasilModal' || event.target.classList.contains('pv-wrap')) closePreviewHasil()">
    {{-- Wrapper flex: kartu di TENGAH layar (min-h-full), tetap scroll kalau kontennya panjang --}}
    <div class="pv-wrap flex min-h-full items-center justify-center p-3 md:p-6">
        <div class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-3 px-4 md:px-5 py-3 border-b border-gray-200">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Preview Hasil Uji</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $p->nomor_uji ?? '-' }} · {{ $p->nomor_kendaraan ?? '-' }}
                        @if ($p->jenis_layanan)
                            · {{ $p->jenis_layanan }}
                        @endif
                    </p>
                </div>
                <button type="button" onclick="closePreviewHasil()" class="text-gray-400 hover:text-gray-600 shrink-0" title="Tutup">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-4 md:px-5 py-4 space-y-4">

                {{-- Foto kendaraan pada record ini --}}
                @if (count($fotoUrls))
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Foto Kendaraan</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($fotoUrls as $f)
                                <figure class="text-center">
                                    <img src="{{ $f['url'] }}" alt="Foto {{ $f['label'] }}" loading="lazy"
                                        class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                                    <figcaption class="text-[11px] text-gray-500 mt-0.5">{{ $f['label'] }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Hasil akhir --}}
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-center">
                    <p class="text-xs text-gray-500 mb-1">
                        Hasil Akhir
                        @if ($p->tanggal_uji)
                            · {{ \Carbon\Carbon::parse($p->tanggal_uji)->translatedFormat('d M Y') }}
                        @endif
                    </p>
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-bold {{ $clsAkhir }}">{{ $lblAkhir }}</span>
                    @if ($p->keterangan_tidak_lulus)
                        <p class="text-xs text-red-700 mt-2">Keterangan: {{ $p->keterangan_tidak_lulus }}</p>
                    @endif
                    @if ($p->nomor_bap_tidak_lulus)
                        <p class="text-xs text-gray-500 mt-1">No. BAP: {{ $p->nomor_bap_tidak_lulus }}</p>
                    @endif
                </div>

                {{-- Hasil per sub-uji --}}
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Hasil per Uji</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        @foreach ($subUji as [$labelUji, [$clsSub, $lblSub]])
                            <div class="rounded-lg border border-gray-200 px-2 py-2 text-center">
                                <p class="text-[11px] text-gray-500 mb-1">{{ $labelUji }}</p>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $clsSub }}">{{ $lblSub }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Angka penting (tampil kalau ada isinya) --}}
                @if (count($angka))
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Hasil Ukur</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($angka as $labelAngka => $nilai)
                                <span class="inline-flex items-center gap-1 rounded-lg bg-gray-50 border border-gray-200 px-2.5 py-1 text-xs text-gray-700">
                                    <span class="text-gray-500">{{ $labelAngka }}:</span>
                                    <span class="font-semibold">{{ $nilai }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Daya Rem (KgF / Nm) per sumbu --}}
                @if (count($remRows))
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Daya Rem (KgF / Nm)</p>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                            @foreach ($remRows as [$labelRem, $nilaiRem])
                                <div class="rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs">
                                    <span class="text-gray-500">{{ $labelRem }}</span>
                                    <span class="float-right font-semibold text-gray-800">{{ $nilaiRem }}</span>
                                </div>
                            @endforeach
                        </div>
                        @if ($remPair)
                            <p class="text-[11px] text-gray-400 mt-1">Format kiri / kanan.</p>
                        @endif
                    </div>
                @endif

                {{-- Footer info --}}
                <div class="flex flex-wrap justify-between gap-2 text-xs text-gray-500 pt-1 border-t border-gray-100">
                    <span>Verifikator: <span class="text-gray-700">{{ $p->nama_verifikator ?? '-' }}</span></span>
                    <span>Dicatat: {{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
