{{-- resources/views/pages/masterKendaraan/components/tambah1.blade.php --}}
<div class="space-y-6">
    <h2 class="text-lg font-bold text-white px-2 py-1 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg">1. Data Kendaraan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Uji <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_uji"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nomor_uji')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Kendaraan <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_kendaraan"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nomor_kendaraan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pemilik</label>
            <select name="jenis_pemilik_id"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                <option value="">Pilih Jenis Pemilik</option>
                <option value="1">Perorangan</option>
                <option value="2">Perusahaan</option>
                <option value="3">Instansi</option>
            </select>
            @error('jenis_pemilik_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
            <input type="text" name="nama_pemilik"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nama_pemilik')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
            <input type="tel" name="nomor_wa"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nomor_wa')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Identitas</label>
            <select name="jenis_identitas"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                <option value="">Pilih Jenis Identitas</option>
                <option value="KTP">KTP</option>
                <option value="SIM">SIM</option>
                <option value="Passport">Passport</option>
                <option value="NPWP">NPWP</option>
            </select>
            @error('jenis_identitas')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Identitas <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_identitas"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nomor_identitas')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
            <input type="text" name="tempat_lahir"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tempat_lahir')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tanggal_lahir')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            @error('jenis_kelamin')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pemilik</label>
            <textarea name="alamat_pemilik" rows="3"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"></textarea>
            @error('alamat_pemilik')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">RT</label>
            <input type="text" name="rt"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('rt')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">RW</label>
            <input type="text" name="rw"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('rw')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan</label>
            <input type="text" name="kelurahan"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('kelurahan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
            <input type="text" name="kecamatan"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('kecamatan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
            <input type="text" name="kabupaten"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('kabupaten')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
            <input type="text" name="provinsi"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('provinsi')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Awal Pakai</label>
            <input type="date" name="awal_pakai"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('awal_pakai')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
            <input type="number" name="tahun"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tahun')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Mesin <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_mesin"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nomor_mesin')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rangka <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_rangka"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nomor_rangka')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kendaraan <span class="text-red-500">*</span></label>
            <select name="vehicle_type_id" id="vehicle_type_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2" required>
                <option value="">Pilih Jenis Kendaraan</option>
                @foreach($vehicleTypes as $vehicleType)
                <option value="{{ $vehicleType->vehicle_type_id }}" {{ old('vehicle_type_id') == $vehicleType->vehicle_type_id ? 'selected' : '' }}>
                    {{ $vehicleType->vehicle_type_code }} - {{ $vehicleType->vehicle_type_name }}
                </option>
                @endforeach
            </select>
            @error('vehicle_type_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <input type="hidden" name="jenis_kendaraan_id" value="">
        </div>

        <!-- Sub Jenis Kendaraan -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sub Jenis Kendaraan <span class="text-red-500">*</span></label>
            <select name="vehicle_sub_id" id="vehicle_sub_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2" disabled required>
                <option value="">Pilih Jenis Kendaraan Dahulu</option>
            </select>
            @error('vehicle_sub_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Jenis Kendaraan</label>
            <textarea name="keterangan_jenis_kendaraan" rows="2"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"></textarea>
            @error('keterangan_jenis_kendaraan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- 1. Merek (DataBrand) - Load semua data -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">1. Merek <span class="text-red-500">*</span> <span class="text-gray-500 text-xs">(DataBrand)</span></label>
            <select name="vehicle_brand_id" id="vehicle_brand_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2" required>
                <option value="">Pilih Merek Terlebih Dahulu</option>
                @foreach($brands as $brand)
                <option value="{{ $brand->vehicle_brand_id }}" {{ old('vehicle_brand_id') == $brand->vehicle_brand_id ? 'selected' : '' }}>
                    {{ $brand->vehicle_brand_code }} - {{ $brand->vehicle_brand_name }}
                </option>
                @endforeach
            </select>
            @error('vehicle_brand_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <input type="hidden" name="merk" value="">
        </div>

        <!-- 2. Tipe (DataVarianType) - Filtered by vehicle_brand_id -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">2. Tipe <span class="text-red-500">*</span> <span class="text-gray-500 text-xs">(DataVarianType)</span></label>
            <select name="vehicle_varian_type_id" id="vehicle_varian_type_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2" disabled required>
                <option value="">Pilih Merek Dahulu</option>
            </select>
            @error('vehicle_varian_type_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- 3. Varian Data (VarianData) - Filtered by vehicle_varian_type_id -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">3. Varian Data <span class="text-red-500">*</span> <span class="text-gray-500 text-xs">(VarianData)</span></label>
            <select name="vehicle_varian_id" id="vehicle_varian_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2" disabled required>
                <option value="">Pilih Tipe Dahulu</option>
            </select>
            @error('vehicle_varian_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        <!-- Tipe Kendaraan (Manual Input) -->
        <!-- <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
            <input type="text" name="tipe"
                value="{{ old('tipe') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tipe')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
         -->

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Importir/Pabrikan</label>
            <input type="text" name="nama_importir"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nama_importir')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Asal Kendaraan <span class="text-red-500">*</span></label>
            {{-- Menggunakan nama 'kabupaten' atau 'status' untuk mewakili asal kendaraan, sesuaikan jika ada kolom spesifik --}}
            <select name="kabupaten"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Asal</option>
                <option value="Kota Batu">Kota Batu</option>
                <option value="Numpang Uji">Numpang Uji</option>
                <option value="Mutasi Keluar">Mutasi Keluar</option>
            </select>
            @error('kabupaten')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Asal Kendaraan (Area) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Asal Kendaraan</label>
            <select name="area_id" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                <option value="">Pilih Asal Kendaraan</option>
                @foreach($areas as $area)
                <option value="{{ $area->area_id }}" {{ old('area_id') == $area->area_id ? 'selected' : '' }}>
                    {{ $area->area_code }} - {{ $area->area_name }}
                </option>
                @endforeach
            </select>
            @error('area_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                <option value="">Pilih Status</option>
                <option value="Umum">Umum</option>
                <option value="Tidak Umum">Tidak Umum</option>
            </select>
            @error('status')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mati Uji <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_mati_uji"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('tanggal_mati_uji')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal STNK <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="tanggal_stnk"
                value="{{ old('tanggal_stnk') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('tanggal_stnk')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Event: Ketika Merek dipilih (menggunakan Select2 event)
        $('#vehicle_brand_id').on('select2:select', function(e) {
            const brandId = e.params.data.id;
            const $typeSelect = $('#vehicle_varian_type_id');
            const $varianSelect = $('#vehicle_varian_id');

            // Reset Tipe dan Varian
            $typeSelect.html('<option value="">Loading...</option>').prop('disabled', true).trigger('change');
            $varianSelect.html('<option value="">Pilih Tipe Dahulu</option>').prop('disabled', true).trigger('change');

            if (brandId) {
                // Fetch Tipe berdasarkan Merek
                $.ajax({
                    url: `/api/varian-types/${brandId}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let options = '<option value="">Pilih Tipe</option>';
                        if (data.length > 0) {
                            data.forEach(function(type) {
                                options += `<option value="${type.vehicle_varian_type_id}">${type.vehicle_varian_type_code} - ${type.vehicle_varian_type_name}</option>`;
                            });
                            $typeSelect.html(options).prop('disabled', false).trigger('change');
                        } else {
                            $typeSelect.html('<option value="">Tidak ada tipe untuk merek ini</option>').trigger('change');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching types:', error);
                        $typeSelect.html('<option value="">Error loading data</option>').trigger('change');
                    }
                });
            }
        });

        // Event: Ketika Merek di-clear
        $('#vehicle_brand_id').on('select2:clear', function() {
            $('#vehicle_varian_type_id').html('<option value="">Pilih Merek Dahulu</option>').prop('disabled', true).trigger('change');
            $('#vehicle_varian_id').html('<option value="">Pilih Tipe Dahulu</option>').prop('disabled', true).trigger('change');
        });

        // Event: Ketika Tipe dipilih
        $('#vehicle_varian_type_id').on('select2:select', function(e) {
            const typeId = e.params.data.id;
            const $varianSelect = $('#vehicle_varian_id');

            // Reset Varian
            $varianSelect.html('<option value="">Loading...</option>').prop('disabled', true).trigger('change');

            if (typeId) {
                // Fetch Varian berdasarkan Tipe
                $.ajax({
                    url: `/api/varians/${typeId}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let options = '<option value="">Pilih Varian Data</option>';
                        if (data.length > 0) {
                            data.forEach(function(varian) {
                                options += `<option value="${varian.vehicle_varian_id}">${varian.vehicle_varian_code} - ${varian.vehicle_varian_name}</option>`;
                            });
                            $varianSelect.html(options).prop('disabled', false).trigger('change');
                        } else {
                            $varianSelect.html('<option value="">Tidak ada varian untuk tipe ini</option>').trigger('change');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching varians:', error);
                        $varianSelect.html('<option value="">Error loading data</option>').trigger('change');
                    }
                });
            }
        });

        // Event: Ketika Tipe di-clear
        $('#vehicle_varian_type_id').on('select2:clear', function() {
            $('#vehicle_varian_id').html('<option value="">Pilih Tipe Dahulu</option>').prop('disabled', true).trigger('change');
        });

        // ===== CASCADING: Jenis Kendaraan -> Sub Jenis Kendaraan =====

        // Event: Ketika Jenis Kendaraan dipilih
        $('#vehicle_type_id').on('select2:select', function(e) {
            const typeId = e.params.data.id;
            const $subVehicleSelect = $('#vehicle_sub_id');

            // Reset Sub Jenis Kendaraan
            $subVehicleSelect.html('<option value="">Loading...</option>').prop('disabled', true).trigger('change');

            if (typeId) {
                // Fetch Sub Jenis Kendaraan berdasarkan Jenis Kendaraan
                $.ajax({
                    url: `/api/sub-vehicles/${typeId}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let options = '<option value="">Pilih Sub Jenis Kendaraan</option>';
                        if (data.length > 0) {
                            data.forEach(function(subVehicle) {
                                options += `<option value="${subVehicle.vehicle_sub_id}">${subVehicle.vehicle_sub_code} - ${subVehicle.vehicle_sub_name}</option>`;
                            });
                            $subVehicleSelect.html(options).prop('disabled', false).trigger('change');
                        } else {
                            $subVehicleSelect.html('<option value="">Tidak ada sub jenis untuk jenis kendaraan ini</option>').trigger('change');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching sub vehicles:', error);
                        $subVehicleSelect.html('<option value="">Error loading data</option>').trigger('change');
                    }
                });
            }
        });

        // Event: Ketika Jenis Kendaraan di-clear
        $('#vehicle_type_id').on('select2:clear', function() {
            $('#vehicle_sub_id').html('<option value="">Pilih Jenis Kendaraan Dahulu</option>').prop('disabled', true).trigger('change');
        });
    });
</script>
@endpush