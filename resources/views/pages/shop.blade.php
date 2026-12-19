@extends('layouts.app')

@section('title', 'Shop')

@section('content')
    <section class="min-h-screen bg-[#030d0a] py-16">
        <div class="max-w-[1500px] mx-auto px-6 lg:px-12">

            {{-- Heading --}}
            <div class="mb-10">
                <div class="section-line"></div>
                <h1 class="text-4xl md:text-5xl font-black">Our Products</h1>
                <p class="text-gray-300 mt-3">Browse everything we have, or search for a product.</p>
            </div>

            {{-- Search --}}
            <form method="GET" action="{{ route('shop') }}" class="flex flex-col sm:flex-row gap-3 max-w-2xl mb-8">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif

                <input type="text" name="search" value="{{ $search }}" placeholder="Search products..."
                    class="flex-1 rounded-full bg-[#0f2d22] border border-green-800 text-white placeholder-gray-400 px-6 py-3 focus:outline-none focus:border-yellow-400">

                <button type="submit" class="gold-button px-8 py-3 rounded-full font-bold">
                    Search
                </button>
            </form>

            {{-- Category filter --}}
            <div class="flex flex-wrap gap-3 mb-12">
                <a href="{{ route('shop', array_filter(['search' => $search])) }}"
                    class="px-5 py-2 rounded-full border text-sm font-semibold transition
                    {{ ! $activeCategory ? 'bg-yellow-400 text-black border-yellow-400' : 'border-green-800 text-gray-300 hover:border-yellow-400 hover:text-yellow-400' }}">
                    All
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('shop', array_filter(['category' => $category->slug, 'search' => $search])) }}"
                        class="px-5 py-2 rounded-full border text-sm font-semibold transition
                        {{ $activeCategory === $category->slug ? 'bg-yellow-400 text-black border-yellow-400' : 'border-green-800 text-gray-300 hover:border-yellow-400 hover:text-yellow-400' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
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
                            <p class="text-xs uppercase tracking-widest text-green-200 mb-2">
                                {{ $product->category->name }}
                            </p>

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
                    <p class="text-gray-300 col-span-full">No products found.</p>
                @endforelse

            </div>
        </div>
    </section>
@endsection
