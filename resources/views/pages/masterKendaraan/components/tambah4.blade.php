{{-- resources/views/pages/masterKendaraan/components/tambah4.blade.php --}}
<div class="space-y-6">
    <h2 class="text-lg font-bold text-white px-2 py-1 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg">5. Uraian Sumbu</h2>
    <div class="grid grid-cols-1 gap-6">
        <!-- Jumlah Sumbu -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Sumbu <span class="text-red-500">*</span></label>
            <select name="jumlah_sumbu"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Jumlah Sumbu</option>
                @for ($i = 2; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ old('jumlah_sumbu') == $i ? 'selected' : '' }}>{{ $i }} Sumbu</option>
                @endfor
            </select>
            @error('jumlah_sumbu')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfigurasi Sumbu (Jarak Sumbu) -->
        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Konfigurasi & Jarak Sumbu (mm)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu I-II (mm) <span class="text-red-500">*</span></label>
                    <input type="number" name="konfigurasi_sumbu_1" step="1" min="0"
                        value="{{ old('konfigurasi_sumbu_1') }}"
                        placeholder="Contoh: 3200"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('konfigurasi_sumbu_1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu II-III (mm)</label>
                    <input type="number" name="konfigurasi_sumbu_2" step="1" min="0"
                        value="{{ old('konfigurasi_sumbu_2') }}"
                        placeholder="Contoh: 1400"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('konfigurasi_sumbu_2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu III-IV (mm)</label>
                    <input type="number" name="konfigurasi_sumbu_3" step="1" min="0"
                        value="{{ old('konfigurasi_sumbu_3') }}"
                        placeholder="Contoh: 1300"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('konfigurasi_sumbu_3')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jarak Sumbu IV-V (mm)</label>
                    <input type="number" name="konfigurasi_sumbu_4"
                        value="{{ old('konfigurasi_sumbu_4') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('konfigurasi_sumbu_4')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jarak Sumbu V-VI (mm)</label>
                    <input type="number" name="konfigurasi_sumbu_5"
                        value="{{ old('konfigurasi_sumbu_5') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('konfigurasi_sumbu_5')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div> --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfigurasi Sumbu</label>
                    <input type="text" name="konfigurasi_sumbu"
                           value="{{ old('konfigurasi_sumbu') }}"
                           class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('konfigurasi_sumbu')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Berat Kendaraan Per Sumbu -->
        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Berat Kendaraan Per Sumbu (Kg)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu I <span class="text-red-500">*</span></label>
                    <input type="number" id="berat_sumbu_1" name="berat_sumbu_1" step="1" min="0"
                        value="{{ old('berat_sumbu_1', 0) }}"
                        placeholder="Contoh: 1500"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        onchange="calculateTotalBeratSumbu()" oninput="calculateTotalBeratSumbu()"
                        required>
                    @error('berat_sumbu_1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu II</label>
                    <input type="number" id="berat_sumbu_2" name="berat_sumbu_2" step="1" min="0"
                        value="{{ old('berat_sumbu_2', 0) }}"
                        placeholder="Contoh: 1200"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        onchange="calculateTotalBeratSumbu()" oninput="calculateTotalBeratSumbu()">
                    @error('berat_sumbu_2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu III</label>
                    <input type="number" id="berat_sumbu_3" name="berat_sumbu_3" step="1" min="0"
                        value="{{ old('berat_sumbu_3', 0) }}"
                        placeholder="Contoh: 1200"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        onchange="calculateTotalBeratSumbu()" oninput="calculateTotalBeratSumbu()">
                    @error('berat_sumbu_3')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu IV</label>
                    <input type="number" id="berat_sumbu_4" name="berat_sumbu_4" step="1" min="0"
                        value="{{ old('berat_sumbu_4', 0) }}"
                        placeholder="Contoh: 0"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        onchange="calculateTotalBeratSumbu()" oninput="calculateTotalBeratSumbu()">
                    @error('berat_sumbu_4')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Berat Sumbu / Berat Kosong (Kg)</label>
                    <input type="number" id="berat_kosong_calc" name="berat_kosong"
                        value="{{ old('berat_kosong', 0) }}"
                        class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed py-1 px-2"
                        readonly>
                    @error('berat_kosong')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu V</label>
                    <input type="number" name="berat_sumbu_5"
                        value="{{ old('berat_sumbu_5') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('berat_sumbu_5')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu VI</label>
                    <input type="number" name="berat_sumbu_6"
                        value="{{ old('berat_sumbu_6') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('berat_sumbu_6')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div> --}}
            </div>
        </div>

        <!-- Pemakaian Sumbu Ban -->
        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Pemakaian Sumbu Ban</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu I <span class="text-red-500">*</span></label>
                    <input type="text" name="pemakaian_sumbu_1"
                        value="{{ old('pemakaian_sumbu_1') }}"
                        placeholder="Contoh: 2R15"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('pemakaian_sumbu_1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu II</label>
                    <input type="text" name="pemakaian_sumbu_2"
                        value="{{ old('pemakaian_sumbu_2') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('pemakaian_sumbu_2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu III</label>
                    <input type="text" name="pemakaian_sumbu_3"
                        value="{{ old('pemakaian_sumbu_3') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('pemakaian_sumbu_3')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu IV</label>
                    <input type="text" name="pemakaian_sumbu_4"
                        value="{{ old('pemakaian_sumbu_4') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('pemakaian_sumbu_4')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu V</label>
                    <input type="text" name="pemakaian_sumbu_5"
                        value="{{ old('pemakaian_sumbu_5') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('pemakaian_sumbu_5')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu VI</label>
                    <input type="text" name="pemakaian_sumbu_6"
                        value="{{ old('pemakaian_sumbu_6') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('pemakaian_sumbu_6')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div> --}}
            </div>
        </div>

        <!-- Daya Dukung Sesuai Pabrik -->
        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Daya Dukung Sesuai Pabrik (Kg)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu I <span class="text-red-500">*</span></label>
                    <input type="number" name="daya_sumbu_1" step="1" min="0"
                        value="{{ old('daya_sumbu_1') }}"
                        placeholder="Contoh: 2000"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                        required>
                    @error('daya_sumbu_1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu II</label>
                    <input type="number" name="daya_sumbu_2"
                        value="{{ old('daya_sumbu_2') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('daya_sumbu_2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu III</label>
                    <input type="number" name="daya_sumbu_3"
                        value="{{ old('daya_sumbu_3') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('daya_sumbu_3')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu IV</label>
                    <input type="number" name="daya_sumbu_4"
                        value="{{ old('daya_sumbu_4') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('daya_sumbu_4')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu V</label>
                    <input type="number" name="daya_sumbu_5"
                        value="{{ old('daya_sumbu_5') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('daya_sumbu_5')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu VI</label>
                    <input type="number" name="daya_sumbu_6"
                        value="{{ old('daya_sumbu_6') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    @error('daya_sumbu_6')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div> --}}
            </div>
        </div>
    </div>
</div>

<script>
function calculateTotalBeratSumbu() {
    const sumbu1 = parseFloat(document.getElementById('berat_sumbu_1').value) || 0;
    const sumbu2 = parseFloat(document.getElementById('berat_sumbu_2').value) || 0;
    const sumbu3 = parseFloat(document.getElementById('berat_sumbu_3').value) || 0;
    const sumbu4 = parseFloat(document.getElementById('berat_sumbu_4').value) || 0;
    
    const total = sumbu1 + sumbu2 + sumbu3 + sumbu4;
    
    // Update field di tambah4 (yang akan disubmit)
    document.getElementById('berat_kosong_calc').value = total;
    
    // Sync dengan field di tambah2 untuk display
    const displayField = document.getElementById('berat_kosong_display');
    if (displayField) {
        displayField.value = total;
    }
}

// Calculate on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateTotalBeratSumbu();
});
</script>
