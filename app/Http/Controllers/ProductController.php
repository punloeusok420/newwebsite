<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    // ===== ប្តូរតាមជំនាន់សំណួរ =====
    private const FEATURED_COUNT = 4;   // ជំនាន់ ១=4, ២=3, ៣=4
    private const PER_PAGE = 12;        // ជំនាន់ ១=12, ២=9, ៣=8
    // ================================

    private function api()
    {
        return Http::acceptJson()->timeout(10)
            ->baseUrl(rtrim(config('services.products_api.base_url'), '/'));
    }

    // ទាញយកបញ្ជី products ជា array
    private function fetchProducts(): array
    {
        $baseUrl = config('services.products_api.base_url');

        // ទិន្នន័យគំរូ សម្រាប់សាកល្បង UI ពេលមិនទាន់មាន API ពិត
        if (!$baseUrl || str_contains($baseUrl, 'your-api-url-here')) {
            return collect(range(1, 14))->map(fn ($i) => [
                'name' => 'Product ' . $i,
                'price' => 5 + $i,
                'description' => 'Sample description ' . $i,
                'category' => 'Skincare',
                'image' => 'https://placehold.co/600x400',
            ])->all();
        }

        $response = $this->api()->get('/products');
        $json = $response->json();

        if (isset($json['data']) && is_array($json['data'])) {
            return $json['data'];
        }
        if (isset($json['products']) && is_array($json['products'])) {
            return $json['products'];
        }
        return is_array($json) ? $json : [];
    }

    public function home()
    {
        try {
            $featured = array_slice($this->fetchProducts(), 0, self::FEATURED_COUNT);
            $error = null;
        } catch (\Throwable $e) {
            $featured = [];
            $error = 'Unable to load products.';
        }

        return view('home', compact('featured', 'error'));
    }

    public function index(Request $request)
    {
        try {
            $all = $this->fetchProducts();
            $error = null;
        } catch (\Throwable $e) {
            $all = [];
            $error = 'Unable to load products.';
        }

        $page = max(1, (int) $request->query('page', 1));
        $products = new LengthAwarePaginator(
            array_slice($all, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            count($all),
            self::PER_PAGE,
            $page,
            ['path' => $request->url()]
        );

        return view('products.index', compact('products', 'error'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url',
            'description' => 'nullable|string',
        ]);

        try {
            $response = $this->api()->post('/products', $data);
            $ok = $response->successful(); // HTTP 2xx
        } catch (\Throwable $e) {
            $ok = false;
        }

        return $ok
            ? redirect()->route('products.create')->with('success', 'Successfully saved a new product.')
            : redirect()->route('products.create')->withInput()->with('error', 'Saved a new product failed.');
    }
}