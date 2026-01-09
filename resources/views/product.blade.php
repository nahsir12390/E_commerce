@extends('layouts.app')

@section('title', $product->name)

@section('content')
    @livewire('product-details', ['product' => $product])
@endsection