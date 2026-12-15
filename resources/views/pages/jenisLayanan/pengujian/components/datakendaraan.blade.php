<div class="space-y-8">
    <!-- Sertifikasi Kendaraan -->
    <div class="space-y-6">
        <h2 class="text-lg font-bold text-white px-2 py-1 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg">Data
            Kendaraan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Row: No. Polisi & Jenis Pengujian -->
            <div class="md:col-span-2 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Polisi</label>
                        @php
                            $readonly = isset($kendaraan);
                            $baseClasses = 'w-full rounded-lg border-2 border-gray-300 transition-all py-1 px-2';
                            $readonlyClasses = 'bg-gray-100 text-gray-600 cursor-not-allowed';
                            $editableClasses = 'focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50';
                        @endphp
                        <input type="text" name="nomor_kendaraan" value="{{ $kendaraan->nomor_kendaraan ?? '' }}"
                            class="{{ $baseClasses }} {{ $readonly ? $readonlyClasses : $editableClasses }}"
                            {{ $readonly ? 'readonly' : '' }} required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pengujian</label>
                        @php $readonly = true; @endphp
                        <input type="text" name="jenis_pengujian"
                            value="{{ optional(optional($pengujian ?? null)->pendaftaran)->jenisPengujian->name ?? '' }}"
                            class="{{ $baseClasses }} {{ $readonly ? $readonlyClasses : $editableClasses }}"
                            readonly>
                    </div>
                </div>
            </div>

            <!-- Row: Jenis Kendaraan (single, computed input) -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kendaraan</label>
                @php
                    $jenisName = '';
                    if (isset($kendaraan)) {
                        // 1) preferred relation accessor used in models
                        $jenisName = optional($kendaraan->jenisKendaraan)->name ?: '';

                        // 2) requested deep nested fallback: kendaraan->jenis_kendaraan->jenis_kendaraan->name
                        if (empty($jenisName) && isset($kendaraan->jenis_kendaraan)) {
                            $deep = optional($kendaraan->jenis_kendaraan->jenis_kendaraan)->name ?? null;
                            $jenisName = $deep ?: '';
                        }

                        // 3) direct nested object fallback: kendaraan->jenis_kendaraan->name
                        if (empty($jenisName) && isset($kendaraan->jenis_kendaraan)) {
                            $jenisName = optional($kendaraan->jenis_kendaraan)->name ?: '';
                        }

                        // 4) last resort: lookup by foreign key jenis_kendaraan_id
                        if (empty($jenisName) && !empty($kendaraan->jenis_kendaraan_id)) {
                            $jenisName = optional(\App\Models\JenisKendaraan::find($kendaraan->jenis_kendaraan_id))->name ?: '';
                        }
                    }
                @endphp
                <input type="text" name="jenis_kendaraan" value="{{ $jenisName }}"
                    class="{{ $baseClasses }} {{ $readonly ? $readonlyClasses : $editableClasses }}"
                    {{ $readonly ? 'readonly' : '' }} required>
            </div>

            @php
                $noSuratKehilangan = optional(optional($pengujian ?? null)->pendaftaran)->nosuratkehilangan ?? null;
                $isCetakHilang = str_contains(
                    strtolower(optional(optional(optional($pengujian ?? null)->pendaftaran)->jenisPengujian)->name ?? ''),
                    'hilang'
                );
            @endphp
            @if ($isCetakHilang)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Surat Kehilangan</label>
                    <input type="text" value="{{ $noSuratKehilangan ?? '-' }}"
                        class="w-full rounded-lg border-2 border-amber-300 bg-amber-50 text-amber-900 py-1 px-2 font-medium"
                        readonly>
                    <p class="text-xs text-amber-600 mt-1">Nomor surat kehilangan dari data pendaftaran.</p>
                </div>
            @endif

        </div>
    </div>
</div>