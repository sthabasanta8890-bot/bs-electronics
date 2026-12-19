@extends('layouts.app')

@section('title', $product->name)

@php
    // CHANGE THESE to your real shop numbers (country code first, no + or spaces)
    $phone = '977XXXXXXXXXX';
    $whatsapp = '977XXXXXXXXXX';

    $message = urlencode('Hello, I am interested in ' . $product->name . '. Is it available?');
@endphp

@section('content')
    <section class="min-h-screen bg-[#030d0a] py-16">
        <div class="max-w-[1300px] mx-auto px-6 lg:px-12">

            {{-- Breadcrumb --}}
            <nav class="text-sm text-gray-400 mb-8">
                <a href="{{ route('home') }}" class="hover:text-yellow-400">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('category') }}" class="hover:text-yellow-400">Categories</a>
                <span class="mx-2">/</span>
                <a href="{{ route('category.show', $product->category) }}" class="hover:text-yellow-400">
                    {{ $product->category->name }}
                </a>
                <span class="mx-2">/</span>
                <span class="text-yellow-400">{{ $product->name }}</span>
            </nav>

            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-start">

                {{-- Product image --}}
                <div class="glass-card rounded-3xl overflow-hidden">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full max-h-[560px] object-cover">
                    @else
                        <div class="h-96 bg-[#0f2d22]"></div>
                    @endif
                </div>

                {{-- Product details --}}
                <div>
                    <a href="{{ route('category.show', $product->category) }}"
                        class="inline-block text-xs uppercase tracking-widest text-green-200 border border-green-800 rounded-full px-4 py-1 hover:border-yellow-400 hover:text-yellow-400 transition">
                        {{ $product->category->name }}
                    </a>

                    <h1 class="text-4xl md:text-5xl font-black mt-5 leading-tight">{{ $product->name }}</h1>

                    <p class="gold-text text-3xl font-bold mt-5">
                        @if ($product->price)
                            Rs. {{ number_format($product->price) }}
                        @else
                            Call for price
                        @endif
                    </p>

                    @if ($product->description)
                        <div class="text-gray-300 text-lg leading-relaxed mt-6">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    @endif

                    {{-- Contact buttons --}}
                    <div class="flex flex-wrap gap-4 mt-10">
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ $message }}" target="_blank" rel="noopener"
                            class="gold-button px-7 py-3 rounded-full font-bold">
                            WhatsApp Us
                        </a>

                        <a href="tel:+{{ $phone }}"
                            class="border border-yellow-400 text-white px-7 py-3 rounded-full hover:bg-yellow-400 hover:text-black transition">
                            Call Now
                        </a>
                    </div>

                    <p class="text-gray-400 text-sm mt-6">
                        Visit our shop to see this product in person.
                    </p>
                </div>

            </div>
        </div>
    </section>
@endsection
