<div class="space-y-8">
    <!-- Sertifikasi Kendaraan -->
    <div class="space-y-6">
        <h2 class="text-lg font-bold text-white px-2 py-1 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg">Rekap
            Uji</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- SRUT -->
            <div class="md:col-span-2 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    @php
// Determine if current user is a verifikator. Project uses `role` column on users.
$isVerifikator = auth()->check() && (auth()->user()->role->name ?? '') === 'verifikator';
$base = 'w-full rounded-lg border-2 border-gray-300 transition-all py-1 px-2';
$readonlyClasses = 'bg-gray-100 text-gray-600 cursor-not-allowed';
$editableClasses = 'focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50';
                    @endphp

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Verifikator</label>
                        @php
$verifName = optional($pengujian->user_verifikator ?? null)->nama_lengkap ?? optional($pengujian ?? null)->nama_verifikator ?? '';
                        @endphp
                        <input type="text" name="nama_verifikator" value="{{ old('nama_verifikator', $verifName) }}"
                            class="{{ $base }} {{ $readonlyClasses }}" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Uji</label>
                        @php
$statusLabel = '';
$statusColor = '';
$hasPic = $pengujian->pic_pra_uji || $pengujian->pic_uji_emisi || $pengujian->pic_uji_pit_lift || $pengujian->pic_uji_lampu || $pengujian->pic_uji_rem || $pengujian->pic_uji_kuncup || $pengujian->pic_uji_speedo;

if (!empty($pengujian->pic_verifikator)) {
    // Sudah diverifikasi
    if ($pengujian->hasil_pengujian == 1) {
        $statusLabel = 'Tidak Lulus';
        $statusColor = 'text-red-600';
    } elseif ($pengujian->hasil_pengujian == 2) {
        $statusLabel = 'Lulus';
        $statusColor = 'text-green-600';
    }
} elseif (isset($pengujian->hasil_pengujian) && $pengujian->hasil_pengujian !== null) {
    // Ada hasil tapi belum verifikasi = menunggu persetujuan
    if ($pengujian->hasil_pengujian == 1) {
        $statusLabel = 'Tidak Lulus - Menunggu Persetujuan';
        $statusColor = 'text-orange-600';
    } elseif ($pengujian->hasil_pengujian == 2) {
        $statusLabel = 'Lulus - Menunggu Persetujuan';
        $statusColor = 'text-orange-600';
    }
} elseif ($hasPic) {
    $statusLabel = 'Berlangsung';
    $statusColor = 'text-blue-600';
} else {
    $statusLabel = 'Belum Uji';
    $statusColor = 'text-gray-500';
}
                        @endphp
                        <input type="text" name="status_uji" value="{{ old('status_uji', $statusLabel) }}"
                            class="{{ $base }} {{ $readonlyClasses }} font-semibold {{ $statusColor }}" readonly>
                    </div>

                    @php
                        $isVerified = !empty($pengujian->pic_verifikator);
                        $canVerifyNow = !empty($is_enable_verification) && $is_enable_verification === true && !$isVerified;
                        $canCancelNow = $isVerified;
                    @endphp

                    <button id="verifikasi-btn" type="button" {{ $canVerifyNow ? '' : 'disabled' }}
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white rounded-lg bg-gradient-to-r from-emerald-600 to-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:from-emerald-600 disabled:hover:to-emerald-700 {{ $canVerifyNow ? 'hover:from-emerald-700 hover:to-emerald-800' : '' }}">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Verifikasi
                    </button>

                    <button id="batalkan-btn" type="button" {{ $canCancelNow ? '' : 'disabled' }}
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-red-600 to-red-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:from-red-600 disabled:hover:to-red-700 {{ $canCancelNow ? 'hover:from-red-700 hover:to-red-800' : '' }}">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18 18 6M6 6l12 12" />
                        </svg>
                        Batalkan
                    </button>

                    {{-- Batalkan Verifikasi Button removed - no longer needed in form --}}
                </div>
            </div>
            <!-- Penguji Approval Section -->
            <div class="md:col-span-2 space-y-4 p-4 mt-4 border-2 border-dashed border-gray-300 rounded-lg">
                @include('pages.jenisLayanan.pengujian.components.approval-cards')
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const verifikasiBtn = document.getElementById('verifikasi-btn');
        const batalkanBtn = document.getElementById('batalkan-btn');
        const initialCanVerify = @json($canVerifyNow);
        const initialCanCancel = @json($canCancelNow);

        // Handle Verifikasi Button
        if (verifikasiBtn) {
            async function confirmAndVerify() {
                let ok = false;
                if (window.Swal) {
                    const result = await Swal.fire({
                        title: 'Konfirmasi Verifikasi',
                        text: 'Apakah Anda yakin ingin memverifikasi hasil pengujian ini? Tindakan ini tidak dapat dibatalkan.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Verifikasi',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#059669',
                        cancelButtonColor: '#dc2626'
                    });
                    ok = result.isConfirmed;
                } else {
                    ok = confirm('Apakah Anda yakin ingin memverifikasi hasil pengujian ini? Tindakan ini tidak dapat dibatalkan.');
                }

                if (!ok) return;

                if (window.Swal) {
                    Swal.fire({
                        title: 'Memproses Verifikasi...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                }

                verifikasiBtn.disabled = true;
                try {
                    const pengujianId = '{{ $pengujian->id ?? 0 }}';
                    const url = `/pengujian/${pengujianId}/verifikasi`;

                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        credentials: 'same-origin'
                    });

                    const json = await res.json().catch(() => ({}));

                    if (res.ok) {
                        if (window.Swal) {
                            await Swal.fire({
                                title: 'Berhasil!',
                                text: json.message || 'Verifikasi berhasil dilakukan',
                                icon: 'success',
                                confirmButtonColor: '#059669'
                            });
                        } else {
                            alert(json.message || 'Verifikasi berhasil dilakukan');
                        }
                        window.location.reload();
                    } else {
                        if (window.Swal) {
                            Swal.fire({
                                title: 'Gagal',
                                text: json.message || json.error || 'Verifikasi gagal dilakukan',
                                icon: 'error',
                                confirmButtonColor: '#dc2626'
                            });
                        } else {
                            alert(json.message || json.error || 'Verifikasi gagal dilakukan');
                        }
                    }
                } catch (err) {
                    console.error(err);
                    if (window.Swal) {
                        Swal.fire({
                            title: 'Kesalahan',
                            text: 'Terjadi kesalahan saat melakukan verifikasi',
                            icon: 'error',
                            confirmButtonColor: '#dc2626'
                        });
                    } else {
                        alert('Terjadi kesalahan saat melakukan verifikasi');
                    }
                } finally {
                    verifikasiBtn.disabled = !initialCanVerify;
                    batalkanBtn.disabled = !initialCanCancel;
                    // Removed Swal.close() - let user close the alert manually
                }
            }

            verifikasiBtn.addEventListener('click', function (e) {
                e.preventDefault();
                confirmAndVerify();
            });
        }

        // Handle Batalkan Button
        if (batalkanBtn) {
            async function confirmAndCancel() {
                let ok = false;
                if (window.Swal) {
                    const result = await Swal.fire({
                        title: 'Konfirmasi Pembatalan',
                        text: 'Apakah Anda yakin ingin membatalkan verifikasi pengujian ini? Data verifikasi akan dihapus.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280'
                    });
                    ok = result.isConfirmed;
                } else {
                    ok = confirm('Apakah Anda yakin ingin membatalkan verifikasi pengujian ini? Data verifikasi akan dihapus.');
                }

                if (!ok) return;

                if (window.Swal) {
                    Swal.fire({
                        title: 'Membatalkan Verifikasi...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                }

                batalkanBtn.disabled = true;
                try {
                    const pengujianId = '{{ $pengujian->id ?? 0 }}';
                    const url = `/pengujian/cancel-sync`;

                    const formData = new FormData();
                    formData.append('id', pengujianId);

                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData,
                        credentials: 'same-origin'
                    });

                    if (res.ok) {
                        if (window.Swal) {
                            await Swal.fire({
                                title: 'Berhasil!',
                                text: 'Verifikasi berhasil dibatalkan. Pengujian dikembalikan ke status berlangsung.',
                                icon: 'success',
                                confirmButtonColor: '#059669'
                            });
                        } else {
                            alert('Verifikasi berhasil dibatalkan. Pengujian dikembalikan ke status berlangsung.');
                        }
                        // Reload page after user confirms the success message
                        window.location.reload();
                    } else {
                        const json = await res.json().catch(() => ({}));
                        if (window.Swal) {
                            await Swal.fire({
                                title: 'Gagal',
                                text: json.message || 'Pembatalan verifikasi gagal dilakukan',
                                icon: 'error',
                                confirmButtonColor: '#dc2626'
                            });
                        } else {
                            alert(json.message || 'Pembatalan verifikasi gagal dilakukan');
                        }
                        // No reload on failure, user can try again
                    }
                } catch (err) {
                    console.error(err);
                    if (window.Swal) {
                        Swal.fire({
                            title: 'Kesalahan',
                            text: 'Terjadi kesalahan saat membatalkan verifikasi',
                            icon: 'error',
                            confirmButtonColor: '#dc2626'
                        });
                    } else {
                        alert('Terjadi kesalahan saat membatalkan verifikasi');
                    }
                } finally {
                    verifikasiBtn.disabled = !initialCanVerify;
                    batalkanBtn.disabled = !initialCanCancel;
                    if (window.Swal) Swal.close();
                }
            }

            batalkanBtn.addEventListener('click', function (e) {
                e.preventDefault();
                confirmAndCancel();
            });
        }

        // Handle Batalkan Verifikasi Button (untuk pengujian yang sudah diverifikasi)
        const batalkanVerifikasiBtn = document.getElementById('batalkan-verifikasi-btn');
        if (batalkanVerifikasiBtn) {
            batalkanVerifikasiBtn.addEventListener('click', async function (e) {
                e.preventDefault();

                // Show confirmation dialog
                if (window.Swal) {
                    const result = await Swal.fire({
                        title: 'Konfirmasi Batal Verifikasi',
                        text: 'Apakah Anda yakin ingin membatalkan verifikasi pengujian ini? Status akan kembali ke "Belum/Berlangsung".',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Tidak'
                    });

                    if (!result.isConfirmed) {
                        return;
                    }

                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang membatalkan verifikasi',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                } else {
                    if (!confirm('Apakah Anda yakin ingin membatalkan verifikasi pengujian ini?')) {
                        return;
                    }
                }

                // Send AJAX request
                const pengujianId = '{{ $pengujian->id ?? 0 }}';
                const token = '{{ csrf_token() }}';

                try {
                    const response = await fetch('{{ route("pengujian.cancel_sync") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ id: pengujianId })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        if (window.Swal) {
                            await Swal.fire({
                                title: 'Berhasil!',
                                text: data.message || 'Verifikasi berhasil dibatalkan',
                                icon: 'success',
                                confirmButtonColor: '#3085d6'
                            });
                        } else {
                            alert(data.message || 'Verifikasi berhasil dibatalkan');
                        }
                        // Reload page after success
                        window.location.reload();
                    } else {
                        if (window.Swal) {
                            Swal.fire({
                                title: 'Gagal!',
                                text: data.message || 'Terjadi kesalahan saat membatalkan verifikasi',
                                icon: 'error',
                                confirmButtonColor: '#d33'
                            });
                        } else {
                            alert(data.message || 'Terjadi kesalahan saat membatalkan verifikasi');
                        }
                    }
                } catch (error) {
                    console.error('Error:', error);
                    if (window.Swal) {
                        Swal.fire({
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat membatalkan verifikasi',
                            icon: 'error',
                            confirmButtonColor: '#d33'
                        });
                    } else {
                        alert('Terjadi kesalahan saat membatalkan verifikasi');
                    }
                }
            });
        }
    })();
</script>