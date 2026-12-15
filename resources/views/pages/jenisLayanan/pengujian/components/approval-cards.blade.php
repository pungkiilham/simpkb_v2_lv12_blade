@php
    // Cek apakah semua uji sudah selesai (semua hasil uji sudah diisi)
    $allTestsCompleted = !is_null($pengujian->hasil_pra_uji) &&
        !is_null($pengujian->hasil_uji_emisi) &&
        !is_null($pengujian->hasil_uji_pit_lift) &&
        !is_null($pengujian->hasil_uji_lampu) &&
        !is_null($pengujian->hasil_uji_rem) &&
        !is_null($pengujian->hasil_uji_kuncup) &&
        !is_null($pengujian->hasil_uji_speedo);

    // Urutkan penguji berdasarkan urutan di persetujuan_penguji untuk kunci urutan
    $sortedPengujiUsers = collect();
    if (is_array($pengujian->persetujuan_penguji) && count($pengujian->persetujuan_penguji) > 0) {
        // Sort by key (penguji_1, penguji_2, dst) untuk mempertahankan urutan
        $sortedApprovals = $pengujian->persetujuan_penguji;
        ksort($sortedApprovals);

        foreach ($sortedApprovals as $key => $data) {
            $user = $pengujiUsers->firstWhere('id', $data['user_id']);
            if ($user) {
                $sortedPengujiUsers->push($user);
            }
        }
    } else {
        $sortedPengujiUsers = $pengujiUsers;
    }
@endphp

{{-- Card approval selalu muncul jika ada penguji yang ditugaskan --}}
{{-- Button approve/reject hanya aktif untuk user yang sesuai dan status pending --}}

@if(count($pengujiUsers) > 0)
    <!-- Button Refresh PIC - Full Width di atas card -->
    @if($allTestsCompleted && !$allPengujiApproved)
        <button onclick="handleRefreshPIC('{{$pengujian->id}}')" 
            class="w-full mb-3 px-4 py-3 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition-all duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Refresh PIC Penguji
        </button>
    @endif

    <!-- Approval Penguji Cards -->
    <div class="bg-white rounded-xl shadow-lg p-4 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Persetujuan Penguji
            </h2>
            @if($allPengujiApproved)
                <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                    ✓ Semua Penguji Menyetujui
                </span>
            @elseif(!$allTestsCompleted)
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                    ⏳ Menunggu Pengujian Selesai
                </span>
            @else
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-semibold rounded-full">
                    ⏱ Menunggu Persetujuan
                </span>
            @endif
        </div>

        {{-- Info jika belum semua test selesai --}}
        @if(!$allTestsCompleted)
            <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-400 rounded">
                <p class="text-sm text-blue-700 mb-2">
                    <strong>Persetujuan dapat dilakukan setelah semua jenis pengujian selesai.</strong>
                </p>
                <p class="text-xs text-blue-600">
                    Status Pengujian:
                    {{ is_null($pengujian->hasil_pra_uji) ? '⏳ Pra Uji' : '✓ Pra Uji' }},
                    {{ is_null($pengujian->hasil_uji_emisi) ? '⏳ Uji Emisi' : '✓ Uji Emisi' }},
                    {{ is_null($pengujian->hasil_uji_pit_lift) ? '⏳ Uji Pit/Lift' : '✓ Uji Pit/Lift' }},
                    {{ is_null($pengujian->hasil_uji_lampu) ? '⏳ Uji Lampu' : '✓ Uji Lampu' }},
                    {{ is_null($pengujian->hasil_uji_rem) ? '⏳ Uji Rem' : '✓ Uji Rem' }},
                    {{ is_null($pengujian->hasil_uji_kuncup) ? '⏳ Uji Kuncup' : '✓ Uji Kuncup' }},
                    {{ is_null($pengujian->hasil_uji_speedo) ? '⏳ Uji Speedo' : '✓ Uji Speedo' }}
                </p>
            </div>
        @endif

        @if(count($sortedPengujiUsers) > 0)
            <!-- Grid max 2 kolom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($sortedPengujiUsers as $index => $penguji)
                    @php
                        // Find approval data by user_id instead of assuming position
                        $approvalData = null;
                        $pengujiKey = null;

                        if (is_array($pengujian->persetujuan_penguji)) {
                            foreach ($pengujian->persetujuan_penguji as $key => $data) {
                                if (isset($data['user_id']) && $data['user_id'] == $penguji->id) {
                                    $approvalData = $data;
                                    $pengujiKey = $key;
                                    break;
                                }
                            }
                        }

                        $status = $approvalData['status'] ?? 'pending';
                        $isCurrentUser = Auth::id() == $penguji->id;

                        // Cari jenis pengujian yang dikerjakan penguji ini
                        $jenisUjiDikerjakan = [];
                        if ($pengujian->pic_pra_uji == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Pra Uji';
                        if ($pengujian->pic_uji_emisi == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Uji Emisi';
                        if ($pengujian->pic_uji_pit_lift == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Pit/Lift';
                        if ($pengujian->pic_uji_lampu == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Lampu';
                        if ($pengujian->pic_uji_rem == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Rem';
                        if ($pengujian->pic_uji_kuncup == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Kuncup';
                        if ($pengujian->pic_uji_speedo == $penguji->id)
                            $jenisUjiDikerjakan[] = 'Speedo';

                        // Determine card styling based on status
                        $cardClass = 'border-2 ';
                        $badgeClass = '';
                        $statusText = '';

                        switch ($status) {
                            case 'approved':
                                $cardClass .= 'border-green-500 bg-green-50';
                                $badgeClass = 'bg-green-100 text-green-800';
                                $statusText = 'Disetujui';
                                break;
                            case 'rejected':
                                $cardClass .= 'border-red-500 bg-red-50';
                                $badgeClass = 'bg-red-100 text-red-800';
                                $statusText = 'Ditolak';
                                break;
                            default:
                                $cardClass .= 'border-gray-300 bg-white';
                                $badgeClass = 'bg-yellow-100 text-yellow-800';
                                $statusText = 'Menunggu';
                        }
                    @endphp

                    <div class="{{$cardClass}} rounded-lg p-4 transition-all duration-200 hover:shadow-md">
                        <!-- Status Badge di atas -->
                        <div class="mb-2">
                            <span class="{{$badgeClass}} px-2 py-1 text-xs font-semibold rounded-full">
                                {{$statusText}}
                            </span>
                        </div>

                        <!-- Penguji Header -->
                        <div class="mb-3">
                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    {{$penguji->nama_lengkap}}
                                    @if($isCurrentUser)
                                        <span class="text-xs text-indigo-600 ml-1">(Anda)</span>
                                    @endif
                                </h3>
                                <p class="text-xs text-gray-500">{{$penguji->role->name ?? 'Penguji'}}</p>
                                @if(count($jenisUjiDikerjakan) > 0)
                                    <p class="text-xs text-indigo-600 mt-0.5">
                                        <span class="font-medium">Mengerjakan:</span> {{ implode(', ', $jenisUjiDikerjakan) }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Approval Time -->
                        @if(isset($approvalData['approved_at']))
                            <p class="text-xs text-gray-500 mb-3">
                                <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{\Carbon\Carbon::parse($approvalData['approved_at'])->format('d/m/Y H:i')}}
                            </p>
                        @endif

                        <!-- Action Buttons (only for current user, pending status, all tests completed, and editable) -->
                        @if($isCurrentUser && $status === 'pending' && $is_editable && $allTestsCompleted)
                            <div class="flex gap-2 mt-3 pt-3 border-t border-gray-200">
                                <button onclick="handleApproval('{{$pengujian->id}}', 'approved')"
                                    class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Setujui
                                </button>
                                <button onclick="handleApproval('{{$pengujian->id}}', 'rejected')"
                                    class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Tolak
                                </button>
                            </div>
                        @elseif($status === 'pending')
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <p class="text-xs text-gray-600 text-center mb-2">
                                    @if(!$allTestsCompleted)
                                        <svg class="w-3 h-3 inline text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Menunggu pengujian selesai
                                    @elseif(!$isCurrentUser)
                                        <svg class="w-3 h-3 inline text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Menunggu persetujuan dari <strong>{{$penguji->nama_lengkap}}</strong>
                                    @else
                                        <svg class="w-3 h-3 inline text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Menunggu persetujuan Anda
                                    @endif
                                </p>
                                @if($isCurrentUser)
                                    <p class="text-xs text-center">
                                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 rounded">
                                            Anda login sebagai: <strong>{{ Auth::user()->name }}</strong>
                                        </span>
                                    </p>
                                @endif
                            </div>
                        @elseif($status !== 'pending')
                            <div class="mt-3 pt-3 border-t border-gray-200 text-center">
                                <p class="text-xs text-gray-600">
                                    @if($status === 'approved')
                                        <svg class="w-3 h-3 inline text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Pengujian telah disetujui
                                    @else
                                        <svg class="w-3 h-3 inline text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Pengujian ditolak
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@else
    <!-- Info: Belum ada penguji ditugaskan -->
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Card Persetujuan Penguji</strong> akan muncul setelah ada penguji yang ditugaskan pada setiap
                    jenis uji (PIC Pra Uji, PIC Uji Emisi, PIC Pit Lift, PIC Lampu, PIC Rem, PIC Kuncup, PIC Speedo).
                </p>
            </div>
        </div>
    </div>
@endif

<script>
    function handleApproval(pengujianId, status) {
        const actionText = status === 'approved' ? 'menyetujui' : 'menolak';
        const confirmTitle = status === 'approved' ? 'Setujui Pengujian?' : 'Tolak Pengujian?';
        const confirmText = status === 'approved'
            ? 'Apakah Anda yakin ingin menyetujui pengujian ini?'
            : 'Apakah Anda yakin ingin menolak pengujian ini?';
        const confirmButtonText = status === 'approved' ? 'Ya, Setujui!' : 'Ya, Tolak!';
        const confirmButtonColor = status === 'approved' ? '#16a34a' : '#dc2626';

        Swal.fire({
            title: confirmTitle,
            text: confirmText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: confirmButtonColor,
            cancelButtonColor: '#6b7280',
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Disable buttons
                const buttons = document.querySelectorAll('button[onclick*="handleApproval"]');
                buttons.forEach(btn => btn.disabled = true);

                fetch('{{ route("pengujian.approval.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        pengujian_id: pengujianId,
                        status: status
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#3b82f6',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reload page to show updated status
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: data.message,
                                icon: 'error',
                                confirmButtonColor: '#3b82f6',
                                confirmButtonText: 'OK'
                            });
                            buttons.forEach(btn => btn.disabled = false);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat memproses approval',
                            icon: 'error',
                            confirmButtonColor: '#3b82f6',
                            confirmButtonText: 'OK'
                        });
                        buttons.forEach(btn => btn.disabled = false);
                    });
            }
        });
    }

    function handleRefreshPIC(pengujianId) {
        Swal.fire({
            title: 'Refresh PIC Penguji?',
            html: '<p class="text-sm text-gray-600">Tindakan ini akan:</p>' +
                  '<ul class="text-sm text-left mt-2 space-y-1 text-gray-700">' +
                  '<li>• Update PIC sesuai penugasan saat ini</li>' +
                  '<li>• Menyetujui otomatis seluruh PIC penguji</li>' +
                  '</ul>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Refresh!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch('{{ route("pengujian.approval.refresh") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        pengujian_id: pengujianId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#3b82f6',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Reload page to show updated status
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonColor: '#3b82f6',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat refresh PIC',
                        icon: 'error',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'OK'
                    });
                });
            }
        });
    }
</script>