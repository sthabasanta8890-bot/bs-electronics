<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // The 3 categories with the most products
    $featuredCategories = Category::where('status', true)
        ->withCount(['products' => fn($q) => $q->where('status', true)])
        ->orderByDesc('products_count')
        ->orderBy('name')
        ->take(3)
        ->get();

    return view('pages.home', compact('featuredCategories'));
})->name('home');

// All products (with search and category filter)
Route::get('/shop', function (Request $request) {
    $categories = Category::where('status', true)->orderBy('name')->get();

    $products = Product::with('category')
        ->where('status', true)
        ->whereHas('category', fn($q) => $q->where('status', true))
        ->when($request->query('category'), function ($query, $slug) {
            $query->whereHas('category', fn($q) => $q->where('slug', $slug));
        })
        ->when($request->query('search'), function ($query, $term) {
            $query->where('name', 'like', '%' . $term . '%');
        })
        ->latest()
        ->get();

    return view('pages.shop', [
        'products' => $products,
        'categories' => $categories,
        'activeCategory' => $request->query('category'),
        'search' => $request->query('search'),
    ]);
})->name('shop');

// All categories
Route::get('/category', function () {
    $categories = Category::where('status', true)
        ->with(['products' => fn($q) => $q->where('status', true)->latest()])
        ->withCount(['products' => fn($q) => $q->where('status', true)])
        ->orderBy('name')
        ->get();

    return view('pages.category', compact('categories'));
})->name('category');

// Products inside one category
Route::get('/category/{category:slug}', function (Category $category) {
    abort_unless($category->status, 404);

    $products = $category->products()->where('status', true)->latest()->get();

    return view('pages.category-show', compact('category', 'products'));
})->name('category.show');

// One product
Route::get('/product/{product:slug}', function (Product $product) {
    abort_unless($product->status, 404);

    $product->load('category');

    return view('pages.product', compact('product'));
})->name('product.show');



Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// XML Sitemap for Google Search Console
Route::get('/sitemap.xml', function () {
    $categories = Category::where('status', true)->get(['slug']);

    $products = Product::where('status', true)
        ->whereHas('category', fn($q) => $q->where('status', true))
        ->get(['slug']);

    return response()
        ->view('sitemap', compact('categories', 'products'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

