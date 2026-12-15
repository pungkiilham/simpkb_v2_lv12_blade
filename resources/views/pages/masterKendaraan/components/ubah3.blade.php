{{-- resources/views/pages/masterKendaraan/components/ubah3.blade.php --}}
<div class="space-y-6">
    <h2 class="text-lg font-bold text-white px-2 py-1 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg">4. Spesifikasi Kendaraan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Daya Mesin -->
        <div class="md:col-span-2">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Daya Mesin</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kubikasi Mesin (CC)</label>
                    <input type="number" name="kubikasi_mesin"
                        value="{{ old('kubikasi_mesin', $kendaraan->kubikasi_mesin) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('kubikasi_mesin')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daya Mesin (PS/KW) <span class="text-red-500">*</span></label>
                    <input type="number" name="daya_mesin" step="1" min="0"
                        value="{{ old('daya_mesin', $kendaraan->daya_mesin) }}"
                        placeholder="Contoh: 100"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('daya_mesin')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Bahan Bakar <span class="text-red-500">*</span></label>
                    <select name="fuel_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                        <option value="">Pilih Jenis Bahan Bakar</option>
                        @foreach ($fuels as $item)
                            <option value="{{ $item->fuel_id }}" {{ old('fuel_id', $kendaraan->fuel_id ?? '') == $item->fuel_id ? 'selected' : '' }}>
                                {{ $item->fuel_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('fuel_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <input type="hidden" name="jenis_bahan_bakar_id" value="{{ old('jenis_bahan_bakar_id', $kendaraan->jenis_bahan_bakar_id ?? '') }}">
                </div>
            </div>
        </div>

        <!-- Dimensi Utama -->
        <div class="md:col-span-2">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Dimensi Utama</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Panjang (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="dimensi_panjang" step="1" min="0"
                        value="{{ old('dimensi_panjang', $kendaraan->dimensi_panjang) }}"
                        placeholder="Contoh: 4500"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('dimensi_panjang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lebar (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="dimensi_lebar" step="1" min="0"
                        value="{{ old('dimensi_lebar', $kendaraan->dimensi_lebar) }}"
                        placeholder="Contoh: 1800"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('dimensi_lebar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tinggi (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="dimensi_tinggi" step="1" min="0"
                        value="{{ old('dimensi_tinggi', $kendaraan->dimensi_tinggi) }}"
                        placeholder="Contoh: 2000"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('dimensi_tinggi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Dimensi Bak Muatan/Tangki -->
        <div class="md:col-span-2">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Dimensi Bak Muatan/Tangki</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Panjang (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="bak_panjang" step="1" min="0"
                        value="{{ old('bak_panjang', $kendaraan->bak_panjang) }}"
                        placeholder="Contoh: 3000"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('bak_panjang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lebar (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="bak_lebar" step="1" min="0"
                        value="{{ old('bak_lebar', $kendaraan->bak_lebar) }}"
                        placeholder="Contoh: 1700"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('bak_lebar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tinggi (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="bak_tinggi" step="1" min="0"
                        value="{{ old('bak_tinggi', $kendaraan->bak_tinggi) }}"
                        placeholder="Contoh: 400"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('bak_tinggi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Uraian -->
        <div class="md:col-span-2">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Uraian</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Karoseri</label>
                    <input type="text" name="nama_karoseri"
                        value="{{ old('nama_karoseri', $kendaraan->nama_karoseri) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('nama_karoseri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Warna Kabin</label>
                    <input type="text" name="warna_kabin"
                        value="{{ old('warna_kabin', $kendaraan->warna_kabin) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('warna_kabin')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Warna Bak</label>
                    <input type="text" name="warna_bak"
                        value="{{ old('warna_bak', $kendaraan->warna_bak) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('warna_bak')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bagian Menjulur -->
        <div class="md:col-span-2">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Bagian Menjulur</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">ROH / Belakang (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="roh" step="1" min="0"
                        value="{{ old('roh', $kendaraan->roh) }}"
                        placeholder="Contoh: 800"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('roh')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">FOH / Depan (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="foh" step="1" min="0"
                        value="{{ old('foh', $kendaraan->foh) }}"
                        placeholder="Contoh: 1000"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('foh')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jarak Terendah (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="jarak_terendah" step="1" min="0"
                        value="{{ old('jarak_terendah', $kendaraan->jarak_terendah) }}"
                        placeholder="Contoh: 200"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('jarak_terendah')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Karoseri -->
        <div class="md:col-span-2">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Karoseri</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                    <input type="text" name="jenis_karoseri"
                        value="{{ old('jenis_karoseri', $kendaraan->jenis_karoseri) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('jenis_karoseri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bahan Utama</label>
                    <input type="text" name="bahan_utama"
                        value="{{ old('bahan_utama', $kendaraan->bahan_utama) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('bahan_utama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Field Tempat Duduk dihapus karena duplikat dengan field di ubah2 (Daya Angkut > Orang) --}}
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Duduk</label>
                    <input type="number" name="tempat_duduk"
                        value="{{ old('tempat_duduk', $kendaraan->tempat_duduk) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('tempat_duduk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div> --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Berdiri</label>
                    <input type="number" name="kapasitas_berdiri"
                        value="{{ old('kapasitas_berdiri', $kendaraan->kapasitas_berdiri) }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('kapasitas_berdiri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Function untuk sync Tempat Duduk dari ubah3 ke display field di ubah2
function syncTempatDuduk() {
    const tempatDudukInput = document.getElementById('tempat_duduk_input');
    const tempatDudukDisplay = document.getElementById('tempat_duduk_display');
    
    if (tempatDudukInput && tempatDudukDisplay) {
        tempatDudukDisplay.value = tempatDudukInput.value;
    }
}

// Sync on page load
document.addEventListener('DOMContentLoaded', function() {
    syncTempatDuduk();
});
</script>
