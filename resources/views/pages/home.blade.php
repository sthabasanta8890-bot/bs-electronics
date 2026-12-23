@extends('layouts.app')

@section('title', 'Best Electronics Shop & Repair in Gajuri, Dhading')

@section('meta_description', 'Visit Basanta Shishir Electronics Pasal in Gajuri, Dhading for quality electronics, expert
    watch and radio repair, and professional electronic appliance services.')

@section('content')
    {{-- HERO SECTION --}}
    {{-- HERO BANNER --}}
    <section class="bg-[#030d0a] px-4 sm:px-6 lg:px-12 pt-6 lg:pt-10 pb-6">
        <div class="max-w-[1500px] mx-auto">
            <img src="{{ asset('images/BS Electronics.png') }}" alt="Complete Electronic and Electrical Solutions"
                class="w-full h-auto block rounded-2xl border border-yellow-400/30 shadow-[0_10px_50px_rgba(16,185,129,0.18)]">
        </div>
    </section>



    {{-- TRUST BAR --}}
    <section class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 -mt-2">

        <div
            class="glass-card rounded-2xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-yellow-500/50 py-3 sm:py-5">

            <div class="flex items-center justify-center gap-3 sm:gap-4 px-3 py-3 sm:p-4">
                <span class="text-2xl sm:text-3xl gold-text shrink-0">✦</span>
                <span class="font-bold text-sm sm:text-base text-center">Quality Products</span>
            </div>

            <div class="flex items-center justify-center gap-3 sm:gap-4 px-3 py-3 sm:p-4">
                <span class="text-2xl sm:text-3xl gold-text shrink-0">⚙</span>
                <span class="font-bold text-sm sm:text-base text-center">Expert Technicians</span>
            </div>

            <div class="flex items-center justify-center gap-3 sm:gap-4 px-3 py-3 sm:p-4">
                <span class="text-2xl sm:text-3xl gold-text shrink-0">🤝</span>
                <span class="font-bold text-sm sm:text-base text-center">Reliable Service</span>
            </div>

        </div>
    </section>


    {{-- SHOP AND REPAIR SECTION --}}
    <section class="max-w-[1500px] mx-auto px-5 lg:px-8 py-10">

        <div class="grid lg:grid-cols-2 gap-5">

            {{-- CATEGORIES --}}
            {{-- CATEGORIES (top 3 from the admin panel) --}}
            <div id="categories" class="glass-card rounded-2xl p-5">

                <div class="section-line"></div>

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold">
                            Explore <span class="gold-text">Electronics</span>
                        </h2>
                        <p class="text-gray-300 text-sm mt-1">
                            Latest gadgets, best brands, great deals.
                        </p>
                    </div>

                    <a href="{{ route('shop') }}"
                        class="border border-yellow-500 rounded-full px-4 py-2 text-xs hover:bg-yellow-400 hover:text-black transition">
                        View All Products →
                    </a>

                </div>

                <div class="grid grid-cols-3 gap-3">

                    @forelse ($featuredCategories as $category)
                        <a href="{{ route('category.show', $category) }}"
                            class="category-card block bg-[#10251c] border border-green-900 rounded-xl p-3 text-center">

                            @if ($category->image)
                                <img src="{{ $category->image_url }}" class="h-36 w-full object-contain"
                                    alt="{{ $category->name }}">
                            @else
                                <div class="h-36 w-full flex items-center justify-center text-5xl font-black gold-text">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($category->name, 0, 1)) }}
                                </div>
                            @endif

                            <p class="font-semibold text-sm mt-2">{{ $category->name }}</p>
                        </a>
                    @empty
                        <p class="col-span-3 text-center text-gray-300 text-sm py-10">
                            Add categories from the admin panel.
                        </p>
                    @endforelse

                </div>
            </div>


            {{-- REPAIR SERVICES --}}
            <div id="services" class="glass-card rounded-2xl p-5">

                <div class="section-line"></div>

                <div class="flex justify-between items-center gap-3 mb-4">

                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold">
                            Repair & <span class="gold-text">Services</span>
                        </h2>
                        <p class="text-gray-300 text-sm mt-1">
                            Expert repair services for your devices.
                        </p>
                    </div>

                    <a href="#contact"
                        class="border border-yellow-500 rounded-full px-4 py-2 text-xs text-yellow-400 hover:bg-yellow-400 hover:text-black transition whitespace-nowrap">
                        Book Service →
                    </a>

                </div>

                <div class="service-bg min-h-[220px] rounded-xl flex items-end md:items-center justify-between p-4 gap-2">

                    <div class="text-white font-bold text-sm md:text-base">
                        Professional Device Care
                    </div>

                    <div class="flex flex-col gap-3 text-sm">

                        <span class="bg-black/70 rounded-lg px-3 py-2">📱 Phone Repair</span>

                        <span class="bg-black/70 rounded-lg px-3 py-2">⌚ Watch Service</span>

                        <span class="bg-black/70 rounded-lg px-3 py-2">🎧 Accessories</span>

                    </div>

                </div>
            </div>

        </div>

    </section>





    {{-- CONTACT BANNER --}}
    <section id="contact" class="max-w-[1500px] mx-auto px-5 lg:px-8 pb-12">

        <div class="relative overflow-hidden glass-card rounded-2xl p-6 md:p-8">

            <div class="absolute inset-0 green-glow pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">

                <div class="flex items-center gap-5">

                    <span class="text-5xl text-blue-600">🛡️</span>

                    <div>
                        <h2 class="text-xl md:text-2xl font-bold">
                            Need Help? We're Here for You!
                        </h2>

                        <p class="text-gray-300 text-sm mt-1">
                            Get the best shopping experience and professional support.
                        </p>
                    </div>

                </div>

                <a href="{{ route('contact') }}" class="gold-button rounded-full px-8 py-3 font-bold whitespace-nowrap">
                    Contact Us →
                </a>

            </div>

        </div>

    </section>
@endsection
