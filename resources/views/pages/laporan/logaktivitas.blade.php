@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2 flex-shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Log Aktivitas</h1>
                        <p class="text-sm text-gray-500 mt-0.5">Riwayat aktivitas pengguna dalam sistem</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <form method="GET" action="{{ route('logaktivitas') }}" class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pengguna</label>
                    <select name="user_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Pengguna</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->nama_lengkap ?? $u->username }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        Cari
                    </button>
                    @if (request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'user_id', 'search']))
                        <a href="{{ route('logaktivitas') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            @if ($logs->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p class="text-gray-500">Belum ada log aktivitas.</p>
                </div>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">No</th>
                                    <th class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">Waktu</th>
                                    <th class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">Pengguna</th>
                                    <th class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-36">Aktivitas</th>
                                    <th class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                                    <th class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">IP Address</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $index => $log)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-6 py-3 whitespace-nowrap text-sm text-gray-500">
                                            {{ ($logs->currentPage() - 1) * $logs->perPage() + $index + 1 }}
                                        </td>
                                        <td class="px-3 md:px-6 py-3 whitespace-nowrap text-sm text-gray-700">
                                            {{ $log->created_at->format('d/m/Y') }}<br>
                                            <span class="text-xs text-gray-400">{{ $log->created_at->format('H:i:s') }}</span>
                                        </td>
                                        <td class="px-3 md:px-6 py-3 text-sm text-gray-900 font-medium">
                                            {{ $log->user_name ?? '-' }}
                                        </td>
                                        <td class="px-3 md:px-6 py-3 whitespace-nowrap text-sm">
                                            @php
                                                $badgeClass = match(true) {
                                                    str_contains(strtolower($log->aksi), 'login')  => 'bg-green-100 text-green-800',
                                                    str_contains(strtolower($log->aksi), 'logout') => 'bg-gray-100 text-gray-700',
                                                    str_contains(strtolower($log->aksi), 'hapus')  => 'bg-red-100 text-red-800',
                                                    str_contains(strtolower($log->aksi), 'tambah') => 'bg-blue-100 text-blue-800',
                                                    str_contains(strtolower($log->aksi), 'ubah') || str_contains(strtolower($log->aksi), 'edit') || str_contains(strtolower($log->aksi), 'update') => 'bg-yellow-100 text-yellow-800',
                                                    default => 'bg-indigo-100 text-indigo-800',
                                                };
                                            @endphp
                                            <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badgeClass }}">
                                                {{ $log->aksi }}
                                            </span>
                                        </td>
                                        <td class="px-3 md:px-6 py-3 text-sm text-gray-600">
                                            {{ $log->keterangan ?? '-' }}
                                        </td>
                                        <td class="px-3 md:px-6 py-3 whitespace-nowrap text-sm text-gray-500 font-mono">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($logs->hasPages())
                    <div class="mt-4 border-t pt-4">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>
@endsection
