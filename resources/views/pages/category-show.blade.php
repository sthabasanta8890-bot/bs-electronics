@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <section class="min-h-screen bg-[#030d0a] py-16">
        <div class="max-w-[1500px] mx-auto px-6 lg:px-12">

            {{-- Breadcrumb --}}
            <nav class="text-sm text-gray-400 mb-8">
                <a href="{{ route('home') }}" class="hover:text-yellow-400">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('category') }}" class="hover:text-yellow-400">Categories</a>
                <span class="mx-2">/</span>
                <span class="text-yellow-400">{{ $category->name }}</span>
            </nav>

            {{-- Category heading --}}
            <div class="mb-12 max-w-3xl">
                <div class="section-line"></div>
                <h1 class="text-4xl md:text-5xl font-black">{{ $category->name }}</h1>

                @if ($category->description)
                    <p class="text-gray-300 mt-3 text-lg">{{ $category->description }}</p>
                @endif
            </div>

            {{-- Products --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">

                @forelse ($products as $product)
                    <a href="{{ route('product.show', $product) }}"
                        class="product-card group glass-card rounded-2xl overflow-hidden">

                        <div class="h-56 overflow-hidden bg-[#0f2d22]">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @endif
                        </div>

                        <div class="p-5">
                            <h3 class="text-xl font-bold text-white mb-2">{{ $product->name }}</h3>

                            <p class="text-sm text-gray-300 mb-4">
                                {{ \Illuminate\Support\Str::limit($product->description, 70) }}
                            </p>

                            <p class="gold-text font-bold">
                                @if ($product->price)
                                    Rs. {{ number_format($product->price) }}
                                @else
                                    Call for price
                                @endif
                            </p>
                        </div>
                    </a>
                @empty
                    <p class="text-gray-300">No products in this category yet.</p>
                @endforelse

            </div>
        </div>
    </section>
@endsection
