@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-5 h-5 md:w-6 md:h-6 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Daftar Kendaraan Mati Uji</h2>
                        <p class="text-sm text-gray-600 mt-1">Total: <span
                                class="font-semibold">{{ $total_kendaraan ?? 0 }}</span> kendaraan</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="pullDataBroadcast()"
                        class="inline-flex items-center px-4 py-2 gap-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.5 4.5l7 7-7 7M15.5 4.5l7 7-7 7"></path>
                        </svg>
                        Tarik Data Broadcast
                    </button>
                </div>
            </div>
        </div>

        <!-- Expired Vehicle Tests Section -->
        <div class="bg-white rounded-lg shadow-lg p-4 md:p-6 mb-6">
            <!-- Mobile Cards -->
            <div class="space-y-3 md:hidden">
                @forelse($rows as $row)
                    <div class="border border-gray-200 rounded-lg p-3 bg-white">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $row->kendaraan->nama_pemilik ?? '-' }}</p>
                                <p class="text-xs text-gray-500">{{ $row->kendaraan->nomor_kendaraan ?? '-' }} • {{ $row->kendaraan->nomor_uji ?? '-' }}</p>
                            </div>
                            <div>
                                @if($row->status === 'sent')
                                    <span class="px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">Berhasil</span>
                                @elseif($row->status === 'failed')
                                    <span class="px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">Gagal</span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <p class="text-gray-500">Habis Uji</p>
                                <p class="text-gray-800">{{ optional($row->tanggal_mati_uji)->format('d-m-Y') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Jenis Reminder</p>
                                <p class="text-gray-800">{{ $row->template_code }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-gray-500">No WhatsApp</p>
                                <p class="text-gray-800 break-all">{{ $row->nomor_wa }}</p>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button" onclick="editPhone({{ $row->id }}, '{{ $row->nomor_wa }}')"
                                title="Edit Nomor HP"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-8.2 8.2a1 1 0 0 1-.43.257l-3 1a1 1 0 0 1-1.264-1.264l1-3a1 1 0 0 1 .257-.43l8.2-8.2Z" />
                                </svg>
                            </button>

                            @if($row->status !== 'sent')
                                <button type="button" onclick="sendRow({{ $row->id }})"
                                    title="Kirim Pesan"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-green-600 text-white hover:bg-green-700 shadow-sm">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M3.105 3.105a1 1 0 0 1 1.148-.193l12 6a1 1 0 0 1 0 1.788l-12 6A1 1 0 0 1 2.8 15.617L4.72 10 2.8 4.383a1 1 0 0 1 .305-1.278Z" />
                                    </svg>
                                </button>
                            @endif

                            @if(!empty($row->last_error))
                                <button type="button" onclick="showErrorDetail(@js($row->last_error))"
                                    title="Detail Error"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-yellow-500 text-white hover:bg-yellow-600 shadow-sm">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM9 7a1 1 0 1 1 2 0v3a1 1 0 1 1-2 0V7Zm1 8a1.25 1.25 0 1 0 0-2.5A1.25 1.25 0 0 0 10 15Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-sm text-gray-500 border border-gray-200 rounded-lg">
                        Belum ada data reminder. Klik tombol Tarik Data Broadcast untuk mengambil kandidat kendaraan.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data Pemilik</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Uji</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pol</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Habis Uji</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No WhatsApp</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Reminder</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($rows as $index => $row)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $rows->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $row->kendaraan->nama_pemilik ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $row->kendaraan->nomor_uji ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $row->kendaraan->nomor_kendaraan ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ optional($row->tanggal_mati_uji)->format('d-m-Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $row->nomor_wa }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $row->template_code }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($row->status === 'sent')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Berhasil</span>
                                    @elseif($row->status === 'failed')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Gagal</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="editPhone({{ $row->id }}, '{{ $row->nomor_wa }}')"
                                            title="Edit Nomor HP"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-8.2 8.2a1 1 0 0 1-.43.257l-3 1a1 1 0 0 1-1.264-1.264l1-3a1 1 0 0 1 .257-.43l8.2-8.2Z" />
                                            </svg>
                                        </button>

                                        @if($row->status !== 'sent')
                                            <button type="button" onclick="sendRow({{ $row->id }})"
                                                title="Kirim Pesan"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-green-600 text-white hover:bg-green-700 shadow-sm">
                                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path d="M3.105 3.105a1 1 0 0 1 1.148-.193l12 6a1 1 0 0 1 0 1.788l-12 6A1 1 0 0 1 2.8 15.617L4.72 10 2.8 4.383a1 1 0 0 1 .305-1.278Z" />
                                                </svg>
                                            </button>
                                        @endif

                                        @if(!empty($row->last_error))
                                            <button type="button" onclick="showErrorDetail(@js($row->last_error))"
                                                title="Detail Error"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-yellow-500 text-white hover:bg-yellow-600 shadow-sm">
                                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM9 7a1 1 0 1 1 2 0v3a1 1 0 1 1-2 0V7Zm1 8a1.25 1.25 0 1 0 0-2.5A1.25 1.25 0 0 0 10 15Z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-8 text-center text-sm text-gray-500">
                                    Belum ada data reminder. Klik tombol Tarik Data Broadcast untuk mengambil kandidat kendaraan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $rows->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        async function pullDataBroadcast() {
            const response = await fetch('{{ route('pengaturanwa.reminder.collect') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (response.ok) {
                Swal.fire({
                    title: 'Berhasil',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#16a34a'
                });
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
                return;
            }

            Swal.fire({
                title: 'Gagal',
                text: data.message || 'Gagal menarik data.',
                icon: 'error',
                confirmButtonColor: '#dc2626'
            });
        }

        async function sendRow(id) {
            const confirmResult = await Swal.fire({
                title: 'Kirim Pesan?',
                text: 'Pesan akan dikirim untuk baris ini. Lanjutkan?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280'
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            const response = await fetch(`{{ url('/wa/send-row') }}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (response.ok) {
                await Swal.fire({
                    title: 'Berhasil',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#16a34a'
                });
                window.location.reload();
                return;
            }

            Swal.fire({
                title: 'Gagal',
                text: data.message || 'Gagal mengirim pesan.',
                icon: 'error',
                confirmButtonColor: '#dc2626'
            }).then(() => {
                window.location.reload();
            });
        }

        async function editPhone(id, currentPhone) {
            const result = await Swal.fire({
                title: 'Edit Nomor WhatsApp',
                input: 'text',
                inputValue: currentPhone || '',
                inputLabel: 'Nomor minimal 10 digit',
                inputPlaceholder: 'Contoh: 6281234567890',
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6b7280',
                inputValidator: (value) => {
                    const digits = (value || '').replace(/\D+/g, '');
                    if (!digits || digits.length < 10) {
                        return 'Nomor WhatsApp minimal 10 digit angka.';
                    }
                    return null;
                }
            });

            if (!result.isConfirmed) {
                return;
            }

            const response = await fetch(`{{ url('/wa/update-phone') }}/${id}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nomor_wa: result.value })
            });

            const data = await response.json();
            if (response.ok) {
                await Swal.fire({
                    title: 'Berhasil',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#16a34a'
                });
                window.location.reload();
                return;
            }

            Swal.fire({
                title: 'Gagal',
                text: data.message || 'Gagal memperbarui nomor WhatsApp.',
                icon: 'error',
                confirmButtonColor: '#dc2626'
            });
        }

        function showErrorDetail(message) {
            Swal.fire({
                title: 'Detail Error',
                text: message || 'Tidak ada detail error.',
                icon: 'info',
                confirmButtonColor: '#2563eb'
            });
        }
    </script>
@endpush
