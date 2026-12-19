@extends('layouts.app')

@section('title', 'Categories')

@section('content')

    {{-- HERO BANNER (bigger, same width as the cards) --}}
    <section class="bg-[#030d0a] px-6 lg:px-12 pt-6 lg:pt-10 pb-2">
        <div class="max-w-[1500px] mx-auto">
            <img src="{{ asset('images/banner category.png') }}" alt="Complete Electronic and Electrical Solutions"
                class="w-full h-auto block rounded-2xl border border-yellow-400/30 shadow-[0_10px_50px_rgba(16,185,129,0.18)]">
        </div>
    </section>

    {{-- CATEGORY CARDS (3 in a row, image left, details right) --}}
    <section id="categories" class="bg-[#030d0a] py-12">
        <div class="max-w-[1500px] mx-auto px-6 lg:px-12">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                @forelse ($categories as $category)
                    <div class="category-card glass-card rounded-xl overflow-hidden flex min-h-[170px]">

                        {{-- Image (left) --}}
                        <a href="{{ route('category.show', $category) }}"
                            class="group block w-2/5 shrink-0 overflow-hidden bg-[#0f2d22]">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl font-black gold-text">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($category->name, 0, 1)) }}
                                </div>
                            @endif
                        </a>

                        {{-- Details (right) --}}
                        <div class="p-4 flex flex-col flex-1 min-w-0">

                            <div class="flex items-center gap-2">
                                <span
                                    class="w-7 h-7 rounded-full bg-yellow-400/10 border border-yellow-400/40 flex items-center justify-center gold-text text-xs font-black shrink-0">
                                    {{ $loop->iteration }}
                                </span>
                                <h3 class="text-base font-bold truncate">{{ $category->name }}</h3>
                            </div>

                            <ul class="mt-3 space-y-1 text-xs text-gray-300">
                                @forelse ($category->products->take(3) as $product)
                                    <li class="flex items-center gap-2 min-w-0">
                                        <svg class="w-3.5 h-3.5 text-yellow-400 shrink-0" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.7-9.3a1 1 0 00-1.4-1.4L9 10.6 7.7 9.3a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span class="truncate">{{ $product->name }}</span>
                                    </li>
                                @empty
                                    <li class="text-gray-400">Products coming soon</li>
                                @endforelse

                                @if ($category->products_count > 3)
                                    <li class="text-yellow-400 font-semibold pl-5">
                                        + {{ $category->products_count - 3 }} more
                                    </li>
                                @endif
                            </ul>

                            <a href="{{ route('category.show', $category) }}"
                                class="gold-button mt-auto pt-0 self-start inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold">
                                View Products <span>→</span>
                            </a>

                        </div>
                    </div>
                @empty
                    <p class="text-gray-300 col-span-full">No categories yet. Add some from the admin panel.</p>
                @endforelse

            </div>

        </div>
    </section>
@endsection
