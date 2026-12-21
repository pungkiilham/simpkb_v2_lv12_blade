@extends('layouts.admin')

@section('content')
    @php
        $priv = auth()->user()->role->privileges['33'] ?? [];
        $canWrite = !empty($priv['add']) && !empty($priv['edit']);
    @endphp
    <div class="p-3 md:p-4 max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $asset->nama }}</h1>
                    <p class="text-sm text-gray-500 font-mono">{{ $asset->kode_inventaris }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('aset.index') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">← Kembali</a>
                    @if ($canWrite)
                        <a href="{{ route('aset.edit', $asset->id) }}"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700">Ubah</a>
                    @endif
                    <a href="{{ route('aset.stiker', $asset->id) }}" target="_blank"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg hover:from-indigo-600 hover:to-indigo-700">Stiker QR</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-sm">
                <div><span class="text-gray-500">Kategori:</span> <span class="font-medium">{{ $asset->kategori ?? '-' }}</span></div>
                <div><span class="text-gray-500">Merek / Tipe:</span> <span class="font-medium">{{ $asset->merek ?? '-' }} / {{ $asset->tipe ?? '-' }}</span></div>
                <div><span class="text-gray-500">No. Seri:</span> <span class="font-medium">{{ $asset->no_seri ?? '-' }}</span></div>
                <div><span class="text-gray-500">Lokasi:</span> <span class="font-medium">{{ $asset->lokasi ?? '-' }}</span></div>
                <div><span class="text-gray-500">Tgl perolehan:</span> <span class="font-medium">{{ $asset->tanggal_perolehan?->format('d/m/Y') ?? '-' }}</span></div>
                <div><span class="text-gray-500">Harga perolehan:</span> <span class="font-medium">{{ $asset->harga_perolehan ? 'Rp ' . number_format((float) $asset->harga_perolehan, 0, ',', '.') : '-' }}</span></div>
                <div><span class="text-gray-500">Kondisi:</span>
                    @php $kc = ['baek' => 'bg-green-100 text-green-800', 'kurang' => 'bg-yellow-100 text-yellow-800', 'rusak' => 'bg-red-100 text-red-800', 'hilang' => 'bg-gray-200 text-gray-700'][$asset->kondisi] ?? 'bg-gray-100'; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $kc }}">{{ \App\Models\Asset::KONDISI[$asset->kondisi] ?? $asset->kondisi }}</span>
                </div>
                <div><span class="text-gray-500">Status:</span>
                    @php $sc = ['aktif' => 'bg-blue-100 text-blue-800', 'servis' => 'bg-orange-100 text-orange-800', 'pensiun' => 'bg-gray-200 text-gray-700'][$asset->status] ?? 'bg-gray-100'; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $sc }}">{{ \App\Models\Asset::STATUS[$asset->status] ?? $asset->status }}</span>
                </div>
                <div><span class="text-gray-500">PIC (custodian):</span> <span class="font-medium">{{ $asset->custodian->nama_lengkap ?? '-' }}</span></div>
                <div><span class="text-gray-500">Dibuat:</span> <span class="font-medium">{{ $asset->created_at->format('d/m/Y H:i') }}</span></div>
                @if ($asset->catatan)
                    <div class="md:col-span-2"><span class="text-gray-500">Catatan:</span>
                        <p class="mt-1 text-gray-700 whitespace-pre-line">{{ $asset->catatan }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 mb-4">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">
                Foto ({{ $asset->photos->count() }}/{{ \App\Livewire\Aset\AssetForm::MAX_PHOTOS }})
            </h2>
            @if ($asset->photos->count())
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach ($asset->photos as $p)
                        <a href="{{ Storage::url($p->path) }}" target="_blank">
                            <img src="{{ Storage::url($p->path) }}" class="w-full h-32 object-cover rounded-lg border" alt="">
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Belum ada foto.</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">Riwayat Perubahan</h2>
            <div class="space-y-2 text-sm">
                @forelse ($asset->histories as $h)
                    <div class="flex items-center gap-3 border-b border-gray-100 pb-2">
                        @php $ac = ['created' => 'bg-green-100 text-green-800', 'updated' => 'bg-blue-100 text-blue-800', 'deleted' => 'bg-red-100 text-red-800', 'restored' => 'bg-emerald-100 text-emerald-800'][$h->aksi] ?? 'bg-gray-100'; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $ac }}">{{ $h->aksi }}</span>
                        <span class="text-gray-500">{{ $h->created_at->format('d/m/Y H:i') }}</span>
                        <span class="text-gray-700">{{ $h->user->nama_lengkap ?? '-' }}</span>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada riwayat.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
