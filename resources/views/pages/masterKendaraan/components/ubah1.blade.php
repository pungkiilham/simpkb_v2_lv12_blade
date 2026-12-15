{{-- resources/views/pages/masterKendaraan/components/ubah1.blade.php --}}
<div class="space-y-6">
    <h2 class="text-lg font-bold text-white px-2 py-1 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg">1. Data Kendaraan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Uji</label>
            <input type="text" name="nomor_uji" value="{{ old('nomor_uji', $kendaraan->nomor_uji ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nomor_uji')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Kendaraan</label>
            <input type="text" name="nomor_kendaraan" value="{{ old('nomor_kendaraan', $kendaraan->nomor_kendaraan ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nomor_kendaraan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pemilik</label>
            <select name="jenis_pemilik_id"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                <option value="">Pilih Jenis Pemilik</option>
                <option value="1" {{ old('jenis_pemilik_id', $kendaraan->jenis_pemilik_id ?? '') == '1' ? 'selected' : '' }}>Perorangan</option>
                <option value="2" {{ old('jenis_pemilik_id', $kendaraan->jenis_pemilik_id ?? '') == '2' ? 'selected' : '' }}>Perusahaan</option>
                <option value="3" {{ old('jenis_pemilik_id', $kendaraan->jenis_pemilik_id ?? '') == '3' ? 'selected' : '' }}>Instansi</option>
                {{-- Tambahkan opsi lain sesuai dengan ID dan deskripsi jenis pemilik Anda --}}
            </select>
            @error('jenis_pemilik_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik</label>
            <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $kendaraan->nama_pemilik ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nama_pemilik')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
            <input type="tel" name="nomor_wa" value="{{ old('nomor_wa', $kendaraan->nomor_wa ?? '') }}"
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
                <option value="KTP" {{ old('jenis_identitas', $kendaraan->jenis_identitas ?? '') == 'KTP' ? 'selected' : '' }}>KTP</option>
                <option value="SIM" {{ old('jenis_identitas', $kendaraan->jenis_identitas ?? '') == 'SIM' ? 'selected' : '' }}>SIM</option>
                <option value="Passport" {{ old('jenis_identitas', $kendaraan->jenis_identitas ?? '') == 'Passport' ? 'selected' : '' }}>Passport</option>
                <option value="NPWP" {{ old('jenis_identitas', $kendaraan->jenis_identitas ?? '') == 'NPWP' ? 'selected' : '' }}>NPWP</option>
            </select>
            @error('jenis_identitas')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Identitas</label>
            <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas', $kendaraan->nomor_identitas ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nomor_identitas')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $kendaraan->tempat_lahir ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tempat_lahir')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir"
                value="{{ old('tanggal_lahir', (isset($kendaraan->tanggal_lahir) && $kendaraan->tanggal_lahir && $kendaraan->tanggal_lahir != '0000-00-00') ? \Carbon\Carbon::parse($kendaraan->tanggal_lahir)->format('Y-m-d') : '') }}"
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
                <option value="Laki-laki" {{ old('jenis_kelamin', $kendaraan->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $kendaraan->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pemilik</label>
            <textarea name="alamat_pemilik" rows="3"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">{{ old('alamat_pemilik', $kendaraan->alamat_pemilik ?? '') }}</textarea>
            @error('alamat_pemilik')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">RT</label>
            <input type="text" name="rt" value="{{ old('rt', $kendaraan->rt ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('rt')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">RW</label>
            <input type="text" name="rw" value="{{ old('rw', $kendaraan->rw ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('rw')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan</label>
            <input type="text" name="kelurahan" value="{{ old('kelurahan', $kendaraan->kelurahan ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('kelurahan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
            <input type="text" name="kecamatan" value="{{ old('kecamatan', $kendaraan->kecamatan ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('kecamatan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
            <input type="text" name="kabupaten" value="{{ old('kabupaten', $kendaraan->kabupaten ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('kabupaten')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
            <input type="text" name="provinsi" value="{{ old('provinsi', $kendaraan->provinsi ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('provinsi')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Awal Pakai</label>
            <input type="date" name="awal_pakai"
                value="{{ old('awal_pakai', (isset($kendaraan->awal_pakai) && $kendaraan->awal_pakai && $kendaraan->awal_pakai != '0000-00-00') ? \Carbon\Carbon::parse($kendaraan->awal_pakai)->format('Y-m-d') : '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('awal_pakai')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
            <input type="number" name="tahun" value="{{ old('tahun', $kendaraan->tahun ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tahun')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Mesin <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_mesin" value="{{ old('nomor_mesin', $kendaraan->nomor_mesin ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
            @error('nomor_mesin')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rangka</label>
            <input type="text" name="nomor_rangka" value="{{ old('nomor_rangka', $kendaraan->nomor_rangka ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nomor_rangka')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <!-- Jenis Kendaraan -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kendaraan <span class="text-red-500">*</span></label>
            <select name="vehicle_type_id" id="vehicle_type_id_edit" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Jenis Kendaraan</option>
                @foreach ($vehicleTypes as $item)
                <option value="{{ $item->vehicle_type_id }}" {{ old('vehicle_type_id', $kendaraan->vehicle_type_id ?? '') == $item->vehicle_type_id ? 'selected' : '' }}>
                    {{ $item->vehicle_type_code }} - {{ $item->vehicle_type_name }}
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
            <select name="vehicle_sub_id" id="vehicle_sub_id_edit" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Sub Jenis Kendaraan</option>
                @foreach ($subVehicles as $item)
                <option value="{{ $item->vehicle_sub_id }}"
                    data-type-id="{{ $item->vehicle_type_id }}"
                    {{ old('vehicle_sub_id', $kendaraan->vehicle_sub_id ?? '') == $item->vehicle_sub_id ? 'selected' : '' }}>
                    {{ $item->vehicle_sub_code }} - {{ $item->vehicle_sub_name }}
                </option>
                @endforeach
            </select>
            @error('vehicle_sub_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Jenis Kendaraan</label>
            <textarea name="keterangan_jenis_kendaraan" rows="2"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">{{ old('keterangan_jenis_kendaraan', $kendaraan->keterangan_jenis_kendaraan ?? '') }}</textarea>
            @error('keterangan_jenis_kendaraan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- 1. Merek (DataBrand) - Load semua data -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">1. Merek <span class="text-red-500">*</span> <span class="text-gray-500 text-xs">(DataBrand)</span></label>
            <select name="vehicle_brand_id" id="vehicle_brand_id_edit" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Merek Terlebih Dahulu</option>
                @foreach ($brands as $item)
                <option value="{{ $item->vehicle_brand_id }}" {{ old('vehicle_brand_id', $kendaraan->vehicle_brand_id ?? '') == $item->vehicle_brand_id ? 'selected' : '' }}>
                    {{ $item->vehicle_brand_code }} - {{ $item->vehicle_brand_name }}
                </option>
                @endforeach
            </select>
            @error('vehicle_brand_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <input type="hidden" name="merk" value="{{ old('merk', $kendaraan->merk ?? '') }}">
        </div>

        <!-- 2. Tipe (DataVarianType) - Filtered by vehicle_brand_id -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">2. Tipe <span class="text-red-500">*</span> <span class="text-gray-500 text-xs">(DataVarianType)</span></label>
            <select name="vehicle_varian_type_id" id="vehicle_varian_type_id_edit" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Merek Dahulu</option>
                @foreach ($varianTypes as $item)
                <option value="{{ $item->vehicle_varian_type_id }}"
                    data-brand-id="{{ $item->vehicle_brand_id }}"
                    {{ old('vehicle_varian_type_id', $kendaraan->vehicle_varian_type_id ?? '') == $item->vehicle_varian_type_id ? 'selected' : '' }}>
                    {{ $item->vehicle_varian_type_code }} - {{ $item->vehicle_varian_type_name }}
                </option>
                @endforeach
            </select>
            @error('vehicle_varian_type_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- 3. Varian Data (VarianData) - Filtered by vehicle_varian_type_id -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">3. Varian Data <span class="text-red-500">*</span> <span class="text-gray-500 text-xs">(VarianData)</span></label>
            <select name="vehicle_varian_id" id="vehicle_varian_id_edit" class="select2 w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Tipe Dahulu</option>
                @foreach ($varianDatas as $item)
                <option value="{{ $item->vehicle_varian_id }}"
                    data-type-id="{{ $item->vehicle_varian_type_id }}"
                    {{ old('vehicle_varian_id', $kendaraan->vehicle_varian_id ?? '') == $item->vehicle_varian_id ? 'selected' : '' }}>
                    {{ $item->vehicle_varian_code }} - {{ $item->vehicle_varian_name }}
                </option>
                @endforeach
            </select>
            @error('vehicle_varian_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Importir/Pabrikan</label>
            <input type="text" name="nama_importir" value="{{ old('nama_importir', $kendaraan->nama_importir ?? '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('nama_importir')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Asal Kendaraan <span class="text-red-500">*</span></label>
            <select name="kabupaten"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                required>
                <option value="">Pilih Asal</option>
                <option value="Kota Batu" {{ old('kabupaten', $kendaraan->kabupaten ?? '') == 'Kota Batu' ? 'selected' : '' }}>Kota Batu</option>
                <option value="Numpang Uji" {{ old('kabupaten', $kendaraan->kabupaten ?? '') == 'Numpang Uji' ? 'selected' : '' }}>Numpang Uji</option>
                <option value="Mutasi Keluar" {{ old('kabupaten', $kendaraan->kabupaten ?? '') == 'Mutasi Keluar' ? 'selected' : '' }}>Mutasi Keluar</option>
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
                @foreach ($areas as $item)
                <option value="{{ $item->area_id }}" {{ old('area_id', $kendaraan->area_id ?? '') == $item->area_id ? 'selected' : '' }}>
                    {{ $item->area_code }} - {{ $item->area_name }}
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
                <option value="Umum" {{ old('status', $kendaraan->status ?? '') == 'Umum' ? 'selected' : '' }}>Umum</option>
                <option value="Tidak Umum" {{ old('status', $kendaraan->status ?? '') == 'Tidak Umum' ? 'selected' : '' }}>Tidak Umum</option>
            </select>
            @error('status')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mati Uji</label>
            <input type="date" name="tanggal_mati_uji"
                value="{{ old('tanggal_mati_uji', (isset($kendaraan->tanggal_mati_uji) && $kendaraan->tanggal_mati_uji && $kendaraan->tanggal_mati_uji != '0000-00-00') ? \Carbon\Carbon::parse($kendaraan->tanggal_mati_uji)->format('Y-m-d') : '') }}"
                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
            @error('tanggal_mati_uji')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal STNK <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="tanggal_stnk"
                value="{{ old('tanggal_stnk', (isset($kendaraan->tanggal_stnk) && $kendaraan->tanggal_stnk) ? \Carbon\Carbon::parse($kendaraan->tanggal_stnk)->format('Y-m-d\\TH:i') : '') }}"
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
        const initialBrandId = $('#vehicle_brand_id_edit').val();
        const initialTypeId = $('#vehicle_varian_type_id_edit').val();
        const initialVarianId = $('#vehicle_varian_id_edit').val();

        // Function untuk filter opsi saat page load (mode edit)
        function filterExistingOptionsOnLoad() {
            if (initialBrandId) {
                // Filter Tipe berdasarkan Brand yang dipilih
                $('#vehicle_varian_type_id_edit option').each(function() {
                    const $option = $(this);
                    if ($option.val() && $option.data('brand-id') != initialBrandId) {
                        $option.hide();
                    }
                });
            }

            if (initialTypeId) {
                // Filter Varian berdasarkan Tipe yang dipilih
                $('#vehicle_varian_id_edit option').each(function() {
                    const $option = $(this);
                    if ($option.val() && $option.data('type-id') != initialTypeId) {
                        $option.hide();
                    }
                });
            }
        }

        // Jalankan filter saat page load
        setTimeout(filterExistingOptionsOnLoad, 100);

        // Event: Ketika Merek dipilih (edit mode)
        $('#vehicle_brand_id_edit').on('select2:select', function(e) {
            const brandId = e.params.data.id;
            const $typeSelect = $('#vehicle_varian_type_id_edit');
            const $varianSelect = $('#vehicle_varian_id_edit');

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
        $('#vehicle_brand_id_edit').on('select2:clear', function() {
            $('#vehicle_varian_type_id_edit').html('<option value="">Pilih Merek Dahulu</option>').prop('disabled', true).trigger('change');
            $('#vehicle_varian_id_edit').html('<option value="">Pilih Tipe Dahulu</option>').prop('disabled', true).trigger('change');
        });

        // Event: Ketika Tipe dipilih (edit mode)
        $('#vehicle_varian_type_id_edit').on('select2:select', function(e) {
            const typeId = e.params.data.id;
            const $varianSelect = $('#vehicle_varian_id_edit');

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
        $('#vehicle_varian_type_id_edit').on('select2:clear', function() {
            $('#vehicle_varian_id_edit').html('<option value="">Pilih Tipe Dahulu</option>').prop('disabled', true).trigger('change');
        });

        // ===== CASCADING: Jenis Kendaraan -> Sub Jenis Kendaraan (EDIT MODE) =====

        const initialVehicleTypeId = $('#vehicle_type_id_edit').val();
        const initialSubVehicleId = $('#vehicle_sub_id_edit').val();

        // Function untuk filter Sub Jenis Kendaraan saat page load
        function filterSubVehiclesOnLoad() {
            if (initialVehicleTypeId) {
                // Filter Sub Jenis Kendaraan berdasarkan Jenis Kendaraan yang dipilih
                $('#vehicle_sub_id_edit option').each(function() {
                    const $option = $(this);
                    if ($option.val() && $option.data('type-id') != initialVehicleTypeId) {
                        $option.hide();
                    }
                });
            }
        }

        // Jalankan filter saat page load
        setTimeout(filterSubVehiclesOnLoad, 100);

        // Event: Ketika Jenis Kendaraan dipilih (edit mode)
        $('#vehicle_type_id_edit').on('select2:select', function(e) {
            const typeId = e.params.data.id;
            const $subVehicleSelect = $('#vehicle_sub_id_edit');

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
        $('#vehicle_type_id_edit').on('select2:clear', function() {
            $('#vehicle_sub_id_edit').html('<option value="">Pilih Jenis Kendaraan Dahulu</option>').prop('disabled', true).trigger('change');
        });
    });
</script>
@endpush