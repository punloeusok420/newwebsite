@props(['product'])

@php
    // category អាចជា string ឬ object ដែលមាន name
    $category = is_array($product['category'] ?? null)
        ? ($product['category']['name'] ?? '')
        : ($product['category'] ?? '');
@endphp

<div class="bg-white border border-gray-300 rounded-xl p-3 shadow-sm flex flex-col h-full">
    <img src="{{ $product['image'] ?? 'https://placehold.co/600x400' }}"
         alt="{{ $product['name'] ?? '' }}"
         class="w-full aspect-[3/2] object-cover rounded-lg bg-gray-200">

    <div class="mt-3 flex items-start justify-between gap-2">
        <h3 class="font-semibold text-sm">{{ $product['name'] ?? 'No name' }}</h3>
        <span class="font-semibold text-sm shrink-0">${{ $product['price'] ?? '0' }}</span>
    </div>

    <p class="text-xs text-gray-500 mt-1">{{ $product['description'] ?? '' }}</p>

    @if ($category)
        <p class="text-xs text-gray-400 mt-2">{{ $category }}</p>
    @endif
</div>