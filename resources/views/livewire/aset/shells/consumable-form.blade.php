@extends('layouts.admin')

@section('content')
    <livewire:aset.consumable-form :item-id="$itemId ?? null" />
@endsection
