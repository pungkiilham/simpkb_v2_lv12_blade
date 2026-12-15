<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Kepuasan Masyarakat - DISHUB Kota Batu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen p-4">
        <!-- Header with Logo -->
        <div class="text-center mb-8">
            <img src="{{ asset('assets/logodishub.png') }}" alt="DISHUB Logo" class="h-24 mx-auto mb-4">
            <h1 class="text-3xl font-bold text-gray-800">DINAS PERHUBUNGAN KOTA BATU</h1>
            <p class="text-xl text-gray-600">UPT Pengujian Kendaraan Bermotor</p>
        </div>

        <!-- Survey Form -->
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Survey Kepuasan Masyarakat</h2>

            <form action="{{ route('ikm.submit') }}" method="POST" class="space-y-6">
                @csrf
                <!-- Personal Information -->
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nama Lengkap <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_lengkap') border-red-500 @enderror">
                            @error('nama_lengkap')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">No. Telepon</label>
                            <input type="tel" name="no_telepon" value="{{ old('no_telepon') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('no_telepon') border-red-500 @enderror">
                            @error('no_telepon')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Rating Questions -->
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-gray-800">Penilaian Layanan</h3>

                    <!-- Question 1 -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700 font-medium mb-3">1. Bagaimana penilaian Anda terhadap kecepatan
                            pelayanan? <span class="text-red-500">*</span></p>
                        <div class="flex justify-center space-x-8">
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-red-200 hover:bg-red-50">
                                <input type="radio" name="kecepatan_pelayanan" value="1" class="hidden" required {{ old('kecepatan_pelayanan') == '1' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-red-500 transition-colors">😞</div>
                                <span class="text-sm text-gray-600">Kurang</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-yellow-200 hover:bg-yellow-50">
                                <input type="radio" name="kecepatan_pelayanan" value="2" class="hidden" {{ old('kecepatan_pelayanan') == '2' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-yellow-500 transition-colors">😐
                                </div>
                                <span class="text-sm text-gray-600">Cukup</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-green-200 hover:bg-green-50">
                                <input type="radio" name="kecepatan_pelayanan" value="3" class="hidden" {{ old('kecepatan_pelayanan') == '3' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-green-500 transition-colors">😊</div>
                                <span class="text-sm text-gray-600">Baik</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-green-200 hover:bg-green-50">
                                <input type="radio" name="kecepatan_pelayanan" value="4" class="hidden" {{ old('kecepatan_pelayanan') == '4' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-green-600 transition-colors">😄</div>
                                <span class="text-sm text-gray-600">Sangat Baik</span>
                            </label>
                        </div>
                        @error('kecepatan_pelayanan')
                            <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Question 2 -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700 font-medium mb-3">2. Bagaimana penilaian Anda terhadap keramahan
                            petugas? <span class="text-red-500">*</span></p>
                        <div class="flex justify-center space-x-8">
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-red-200 hover:bg-red-50">
                                <input type="radio" name="keramahan_petugas" value="1" class="hidden" required {{ old('keramahan_petugas') == '1' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-red-500 transition-colors">😞</div>
                                <span class="text-sm text-gray-600">Kurang</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-yellow-200 hover:bg-yellow-50">
                                <input type="radio" name="keramahan_petugas" value="2" class="hidden" {{ old('keramahan_petugas') == '2' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-yellow-500 transition-colors">😐
                                </div>
                                <span class="text-sm text-gray-600">Cukup</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-green-200 hover:bg-green-50">
                                <input type="radio" name="keramahan_petugas" value="3" class="hidden" {{ old('keramahan_petugas') == '3' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-green-500 transition-colors">😊</div>
                                <span class="text-sm text-gray-600">Baik</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-green-200 hover:bg-green-50">
                                <input type="radio" name="keramahan_petugas" value="4" class="hidden" {{ old('keramahan_petugas') == '4' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-green-600 transition-colors">😄</div>
                                <span class="text-sm text-gray-600">Sangat Baik</span>
                            </label>
                        </div>
                        @error('keramahan_petugas')
                            <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Question 3 -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700 font-medium mb-3">3. Bagaimana penilaian Anda terhadap kebersihan
                            fasilitas? <span class="text-red-500">*</span></p>
                        <div class="flex justify-center space-x-8">
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-red-200 hover:bg-red-50">
                                <input type="radio" name="kebersihan_fasilitas" value="1" class="hidden" required {{ old('kebersihan_fasilitas') == '1' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-red-500 transition-colors">😞</div>
                                <span class="text-sm text-gray-600">Kurang</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-yellow-200 hover:bg-yellow-50">
                                <input type="radio" name="kebersihan_fasilitas" value="2" class="hidden" {{ old('kebersihan_fasilitas') == '2' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-yellow-500 transition-colors">😐
                                </div>
                                <span class="text-sm text-gray-600">Cukup</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-green-200 hover:bg-green-50">
                                <input type="radio" name="kebersihan_fasilitas" value="3" class="hidden" {{ old('kebersihan_fasilitas') == '3' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-green-500 transition-colors">😊</div>
                                <span class="text-sm text-gray-600">Baik</span>
                            </label>
                            <label
                                class="flex flex-col items-center cursor-pointer p-3 rounded-lg border-2 border-transparent transition-all duration-200 hover:border-green-200 hover:bg-green-50">
                                <input type="radio" name="kebersihan_fasilitas" value="4" class="hidden" {{ old('kebersihan_fasilitas') == '4' ? 'checked' : '' }}>
                                <div class="text-4xl mb-1 text-gray-400 hover:text-green-600 transition-colors">😄</div>
                                <span class="text-sm text-gray-600">Sangat Baik</span>
                            </label>
                        </div>
                        @error('kebersihan_fasilitas')
                            <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Feedback Text Area -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-gray-700 font-medium mb-2">Saran dan Masukan</label>
                        <textarea name="saran_masukan" rows="4"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('saran_masukan') border-red-500 @enderror"
                            placeholder="Berikan saran atau masukan Anda untuk peningkatan layanan kami...">{{ old('saran_masukan') }}</textarea>
                        @error('saran_masukan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">Kirim
                        Penilaian</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add active state to rating options
        document.querySelectorAll('input[type="radio"]').forEach(input => {
            input.addEventListener('change', function () {
                // Reset all in the same group
                const name = this.getAttribute('name');
                document.querySelectorAll(`input[name="${name}"]`).forEach(radio => {
                    const label = radio.closest('label');
                    const emoji = radio.nextElementSibling;

                    // Reset label styling
                    label.classList.remove('border-red-500', 'bg-red-100', 'border-yellow-500', 'bg-yellow-100', 'border-green-500', 'bg-green-100');
                    label.classList.add('border-transparent');

                    // Reset emoji color
                    emoji.classList.add('text-gray-400');
                    emoji.classList.remove('text-red-500', 'text-yellow-500', 'text-green-500', 'text-green-600');
                });

                // Set active state for selected option
                const value = parseInt(this.value);
                const label = this.closest('label');
                const emoji = this.nextElementSibling;

                // Remove transparent border
                label.classList.remove('border-transparent');

                // Add selected styling based on value
                switch (value) {
                    case 1:
                        label.classList.add('border-red-500', 'bg-red-100');
                        emoji.classList.remove('text-gray-400');
                        emoji.classList.add('text-red-500');
                        break;
                    case 2:
                        label.classList.add('border-yellow-500', 'bg-yellow-100');
                        emoji.classList.remove('text-gray-400');
                        emoji.classList.add('text-yellow-500');
                        break;
                    case 3:
                        label.classList.add('border-green-500', 'bg-green-100');
                        emoji.classList.remove('text-gray-400');
                        emoji.classList.add('text-green-500');
                        break;
                    case 4:
                        label.classList.add('border-green-500', 'bg-green-100');
                        emoji.classList.remove('text-gray-400');
                        emoji.classList.add('text-green-600');
                        break;
                }
            });
        });

        // Initialize active state for old values
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[type="radio"]:checked').forEach(input => {
                input.dispatchEvent(new Event('change'));
            });
        });

        // Show success message if exists
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonColor: '#059669'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                title: 'Periksa Input!',
                text: 'Mohon lengkapi semua field yang diperlukan dengan benar.',
                icon: 'warning',
                confirmButtonColor: '#dc2626'
            });
        @endif
    </script>
</body>

</html>