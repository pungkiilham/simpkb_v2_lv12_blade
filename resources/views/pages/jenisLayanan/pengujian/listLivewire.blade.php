@extends('layouts.admin')

@section('content')
    {{-- M3: shell Blade + island Livewire (pola sama dengan foto-card/verify-bar).
         Component menangani query/filter/paginate; shell hanya membawa layout. --}}
    <livewire:pengujian-list />
@endsection
