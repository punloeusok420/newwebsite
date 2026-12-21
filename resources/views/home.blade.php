@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Featured Products</h1>

    @if ($error)
        <p class="text-red-600 mb-4">{{ $error }}</p>
    @endif

    {{-- Medium: 2 ជួរ, Large: 4 ជួរ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($featured as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
@endsection