@php
    // ===== CHANGE THESE TO YOUR REAL SHOP DETAILS =====
    $shopPhone = '9841985450'; // country code first, no + and no spaces
    $shopWhatsapp = '9843607060'; // same format
    $shopEmail = 'shresthababuchan@gmail.com';
    $shopAddress = 'Gajuri 1, dhading NEPAL';
    $facebookUrl = '#';
    $instagramUrl = '#';
    $tiktokUrl = '#';
    // ===================================================

    $navLinks = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home'), 'arrow' => false],
        ['label' => 'Shop', 'href' => route('shop'), 'active' => request()->routeIs('shop'), 'arrow' => true],
        [
            'label' => 'Categories',
            'href' => route('category'),
            'active' => request()->routeIs('category', 'category.show', 'product.show'),
            'arrow' => true,
        ],

        ['label' => 'Contact', 'href' => route('contact'), 'active' => request()->routeIs('contact'), 'arrow' => false],
    ];

    $footerCategories = \App\Models\Category::where('status', true)->orderBy('name')->take(6)->get();
@endphp
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO -->
    <meta name="google-site-verification" content="2rycSVX7SVNCZKaZdJCsUqVgnGkXsohSuxX_t0RPb1A" />
    <title>@yield('title', 'Electronics Shop & Repair in Gajuri, Dhading') | Basanta Shishir Electronics Pasal</title>

    <meta name="description" content="@yield('meta_description', 'Visit Basanta Shishir Electronics Pasal in Gajuri, Dhading, Nepal for electronics, watch repair, radio repair and electronic appliance services.')">

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Basanta Shishir Electronics Pasal">
    <meta property="og:title" content="@yield('title', 'Electronics Shop & Repair in Gajuri, Dhading') | Basanta Shishir Electronics Pasal">
    <meta property="og:description" content="@yield('meta_description', 'Electronics sales and professional repair services in Gajuri, Dhading, Nepal.')">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Electronics Shop & Repair in Gajuri, Dhading') | Basanta Shishir Electronics Pasal">
    <meta name="twitter:description" content="@yield('meta_description', 'Electronics sales and repair services in Gajuri, Dhading, Nepal.')">

    <!-- Theme -->
    <meta name="theme-color" content="#030d0a">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
            --font-display: "Playfair Display", Georgia, serif;

            --color-ink: #030d0a;
            --color-forest: #0f2d22;
            --color-gold: #f1c64e;
            --color-gold-soft: #ffdb62;
        }
    </style>
</head>


<!-- Google Local Business Structured Data -->
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Store",
        "@id": "https://bselectronics.com.np/#business",
        "name": "Basanta Shishir Electronics Pasal",
        "alternateName": "BS Electronics Pasal",
        "url": "https://bselectronics.com.np",
        "description": "Electronics shop in Gajuri-1, Dhading, Nepal, offering electronic products, watch repair, radio repair and electronic appliance repair services.",
        "telephone": [
            "+9779841985450",
            "+9779843607060"
        ],
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Gajuri-1, near Shree Adarsha Secondary School",
            "addressLocality": "Gajuri",
            "addressRegion": "Bagmati Province",
            "addressCountry": "NP"
        },
        "areaServed": {
            "@type": "Place",
            "name": "Gajuri, Dhading, Nepal"
        },
        "knowsAbout": [
            "Electronics",
            "Watch Repair",
            "Radio Repair",
            "Electronic Appliance Repair",
            "Electrical Supplies"
        ]
    }
    </script>



<body id="top">
    <style>
        body {
            background: #030d0a;
            color: #ffffff;
        }

        .green-glow {
            background: radial-gradient(circle, rgba(16, 185, 129, .20), transparent 70%);
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(15, 45, 34, .85), rgba(5, 18, 14, .95));
            border: 1px solid rgba(70, 130, 100, .35);
        }

        .gold-text {
            color: #f1c64e;
        }

        .gold-button {
            background: linear-gradient(135deg, #f1c64e, #ffdb62);
            color: #111b13;
            transition: .3s ease;
        }

        .gold-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 25px rgba(241, 198, 78, .4);
        }

        .product-card {
            transition: .35s ease;
        }

        .product-card:hover {
            transform: translateY(-7px);
            border-color: #f1c64e;
            box-shadow: 0 10px 35px rgba(16, 185, 129, .13);
        }

        .category-card {
            transition: .35s ease;
        }

        .category-card:hover {
            transform: translateY(-6px);
            border-color: #f1c64e;
        }

        .service-bg {
            background: linear-gradient(90deg, rgba(2, 15, 10, .15), rgba(2, 15, 10, .9)),
                url('https://images.unsplash.com/photo-1581092921461-eab62e97a780?w=1000') center/cover;
        }

        .hero-bg {
            background:
                radial-gradient(ellipse at 75% 50%, rgba(0, 180, 115, .17), transparent 45%),
                linear-gradient(120deg, #020b08, #061b13, #020b08);
        }

        .section-line {
            width: 40px;
            height: 4px;
            background: #f1c64e;
            margin-bottom: 8px;
        }

        html {
            scroll-behavior: smooth;
        }

        /* FIRE EFFECT AROUND LOGO */
        .logo-fire {
            position: relative;
            isolation: isolate;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .logo-fire::before {
            content: "";
            position: absolute;
            inset: 5px;
            z-index: -1;
            border-radius: 50%;

            background:
                radial-gradient(ellipse, rgba(255, 190, 40, .8), transparent 55%),
                radial-gradient(ellipse, rgba(255, 75, 10, .6), transparent 70%);

            filter: blur(18px);
            opacity: 0;
            transform: scale(.75);
            transition: opacity .4s ease, transform .4s ease;
        }

        .logo-fire:hover::before {
            opacity: 1;
            transform: scale(1.35);
            animation: fireGlow .8s ease-in-out infinite alternate;
        }

        .logo-fire img {
            position: relative;
            z-index: 1;
            transition: transform .4s ease;
        }

        .logo-fire:hover img {
            transform: scale(1.08);
        }

        @keyframes fireGlow {
            from {
                filter: blur(15px) brightness(1);
            }

            to {
                filter: blur(24px) brightness(1.5);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .logo-fire:hover::before {
                animation: none;
            }
        }
    </style>


    <header class="sticky top-0 z-50 border-b border-green-900/50 bg-[#030d0a]/95 backdrop-blur-xl">

        <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">

            <nav class="flex items-center justify-between gap-4 py-2">

                {{-- LOGO AND BRAND NAME --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 md:gap-3 group shrink-0">

                    <span class="logo-fire">
                        <img src="{{ asset('images/business logo.webp') }}" alt="BS Electronics Logo"
                            class="w-12 sm:w-14 lg:w-16 h-auto object-contain">
                    </span>

                    <span class="border-l border-yellow-500/50 pl-2 md:pl-3">

                        <span
                            class="block text-base sm:text-lg lg:text-xl font-black italic tracking-wide leading-tight
                        bg-gradient-to-r from-yellow-200 via-yellow-400 to-amber-500
                        bg-clip-text text-transparent whitespace-nowrap">
                            Basanta Shishir
                        </span>

                        <span
                            class="block text-[9px] sm:text-[10px] md:text-xs uppercase
                        tracking-[0.25em] md:tracking-[0.3em]
                        text-gray-300 font-semibold mt-0.5">
                            Electronics
                        </span>

                    </span>
                </a>


                {{-- DESKTOP NAVIGATION --}}
                <div class="hidden lg:flex items-center gap-1 text-sm xl:text-base font-semibold">

                    @foreach ($navLinks as $link)
                        <a href="{{ $link['href'] }}"
                            class="px-3 xl:px-4 py-2 rounded-xl whitespace-nowrap transition duration-300
                            {{ $link['active'] ? 'text-yellow-400 bg-yellow-400/10' : 'text-gray-300 hover:text-yellow-400 hover:bg-white/5' }}">
                            {{ $link['label'] }}
                            @if ($link['arrow'])
                                <span class="text-yellow-400 ml-1">⌄</span>
                            @endif
                        </a>
                    @endforeach

                </div>


                {{-- MOBILE MENU BUTTON --}}
                <button id="mobile-menu-button" type="button" aria-label="Toggle navigation menu" aria-expanded="false"
                    aria-controls="mobile-menu"
                    class="lg:hidden flex items-center justify-center w-10 h-10
                rounded-xl border border-green-800 text-yellow-400
                hover:bg-yellow-400/10 transition duration-300">

                    <svg id="menu-open-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg id="menu-close-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>

            </nav>


            {{-- MOBILE NAVIGATION --}}
            <div id="mobile-menu" class="hidden lg:hidden border-t border-green-900/60 py-3">

                <div class="flex flex-col gap-1 text-base font-semibold">

                    @foreach ($navLinks as $link)
                        <a href="{{ $link['href'] }}"
                            class="px-4 py-2.5 rounded-xl transition
                            {{ $link['active'] ? 'text-yellow-400 bg-yellow-400/10' : 'text-gray-300 hover:text-yellow-400 hover:bg-white/5' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                </div>

            </div>

        </div>

    </header>


    {{-- MOBILE MENU JAVASCRIPT --}}
    <script>
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        menuButton.addEventListener('click', () => {
            const isOpening = mobileMenu.classList.contains('hidden');

            mobileMenu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');

            menuButton.setAttribute('aria-expanded', isOpening);
        });

        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                openIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    </script>


    <main>
        @yield('content')
    </main>


    {{-- FOOTER --}}
    {{-- FOOTER (short, with contact details) --}}
    <footer id="contact" class="border-t border-green-900/50 bg-[#020a07]">

        <div class="h-px bg-gradient-to-r from-transparent via-yellow-400/60 to-transparent"></div>

        <div class="max-w-[1500px] mx-auto px-6 lg:px-12 py-10 grid gap-8 md:grid-cols-3">



            {{-- Contact --}}
            <div>
                <h4 class="gold-text text-xs uppercase tracking-widest font-bold mb-3">Contact Us</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li>📍 {{ $shopAddress }}</li>
                    <li>
                        <a href="tel:+{{ $shopPhone }}" class="hover:text-yellow-400 transition">📞
                            +{{ $shopPhone }}</a>
                    </li>
                </ul>

                <a href="https://wa.me/{{ $shopWhatsapp }}" target="_blank" rel="noopener"
                    class="gold-button inline-block mt-4 px-5 py-2 rounded-full text-sm font-bold">
                    WhatsApp Us
                </a>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-green-900/40">
            <div
                class="max-w-[1500px] mx-auto px-6 lg:px-12 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Basanta Shishir Electronics Pasal. All rights reserved.</p>

                <div class="flex gap-4">
                    <a href="{{ $facebookUrl }}" target="_blank" rel="noopener"
                        class="hover:text-yellow-400 transition">Facebook</a>
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener"
                        class="hover:text-yellow-400 transition">Instagram</a>
                    <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener"
                        class="hover:text-yellow-400 transition">TikTok</a>
                </div>
            </div>
        </div>

    </footer>

</body>

</html>
