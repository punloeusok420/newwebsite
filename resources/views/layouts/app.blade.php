<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Product Website')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex gap-6">
            <a href="{{ route('home') }}" class="font-bold">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('products.create') }}">Add Product</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>