@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Add new product</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            @foreach ($errors->all() as $e)
                <p>{{ $e }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" class="bg-white p-6 rounded shadow max-w-lg space-y-4">
        @csrf
        <div>
            <label class="block mb-1">Name</label>
            <input name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
        </div>
        <div>
            <label class="block mb-1">Price</label>
            <input name="price" type="number" step="0.01" value="{{ old('price') }}" class="w-full border rounded p-2" required>
        </div>
        <div>
            <label class="block mb-1">Image URL</label>
            <input name="image" value="{{ old('image') }}" class="w-full border rounded p-2">
        </div>
        <div>
            <label class="block mb-1">Description</label>
            <textarea name="description" class="w-full border rounded p-2">{{ old('description') }}</textarea>
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save product</button>
    </form>
@endsection