@extends('layouts.admin')

@section('content')
    <livewire:aset.asset-form :asset-id="$assetId ?? null" />
@endsection
