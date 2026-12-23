
@extends('layouts.app')

@section('title', 'Contact Electronics Shop in Gajuri, Dhading')

@section('meta_description', 'Contact Basanta Shishir Electronics Pasal in Gajuri, Dhading, Nepal for electronics purchases, watch repair, radio repair and professional technical support.')

@section('content')

    @php
        // =====================================
        // EDIT YOUR CONTACT DETAILS HERE
        // =====================================

        $phone = '9843607060';
        $whatsapp = '9841985450';
        $email = 'shresthababuchan@gmail.com';
        $address = 'Gajuri-1, Dhading, Nepal';

        // PASTE YOUR GOOGLE MAPS SHARE LINK HERE
        $mapUrl =
            'https://www.google.com/maps/place/Basanta+shishir+electronic+store/@27.805361,84.8777871,733m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3994d5d3b9444a41:0x32710f083e34d683!8m2!3d27.8053563!4d84.880362!16s%2Fg%2F11vllyyp1v!5m2!1e4!1e2?entry=ttu&g_ep=EgoyMDI2MTIxNS4wIKXMDSoASAFQAw%3D%3D';

        // PASTE YOUR GOOGLE MAPS EMBED URL HERE
        $mapEmbedUrl =
            'https://www.google.com/maps/place/Basanta+shishir+electronic+store/@27.805361,84.8777871,733m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3994d5d3b9444a41:0x32710f083e34d683!8m2!3d27.8053563!4d84.880362!16s%2Fg%2F11vllyyp1v!5m2!1e4!1e2?entry=ttu&g_ep=EgoyMDI2MTIxNS4wIKXMDSoASAFQAw%3D%3D';

        // YOUR SHOP IMAGE

    @endphp


    <section class="relative overflow-hidden bg-[#030d0a] px-5 py-16 text-white sm:px-8 lg:px-12">

        <!-- BACKGROUND GLOW -->
        <div class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-green-500/10 blur-[120px]"></div>
        <div class="pointer-events-none absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-green-500/10 blur-[120px]">
        </div>

        <div class="relative mx-auto grid max-w-[1500px] items-center gap-12 lg:grid-cols-2 lg:gap-10">

            <!-- LEFT SIDE -->
            <div>

                <!-- GET IN TOUCH LABEL -->
                <div
                    class="mb-7 inline-flex items-center gap-4 rounded-full border-2 border-green-500 px-7 py-3 shadow-[0_0_18px_rgba(34,197,94,0.15)]">

                    <span class="text-3xl">♧</span>

                    <span class="text-lg font-semibold sm:text-xl">
                        Get in Touch
                    </span>

                </div>


                <!-- MAIN HEADING -->
                <h1 class="text-5xl font-extrabold tracking-tight sm:text-6xl lg:text-7xl xl:text-8xl">
                    Contact
                    <span class="bg-gradient-to-r from-lime-400 to-green-500 bg-clip-text text-transparent">
                        Us
                    </span>
                </h1>


                <!-- DESCRIPTION -->
                <p class="mt-6 max-w-2xl text-lg italic leading-relaxed text-gray-200 sm:text-xl lg:text-2xl">
                    We're here to help! Reach out for any inquiries, support, or assistance.
                </p>


                <!-- CONTACT INFORMATION -->
                <div class="mt-10 grid grid-cols-2 gap-y-8 sm:grid-cols-4">

                    <!-- PHONE -->
                    <a href="tel:{{ $phone }}" class="group border-r border-green-500/60 px-2 text-center">

                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border-2 border-green-500 bg-gradient-to-br from-green-800 to-black text-3xl shadow-[0_0_18px_rgba(34,197,94,0.25)] transition group-hover:-translate-y-1">
                            ☎
                        </div>

                        <h3 class="mt-3 font-bold">Call Us</h3>

                        <span
                            class="mt-3 block break-all rounded-full border border-green-500/50 bg-gradient-to-r from-green-800 to-green-950 px-2 py-3 text-sm font-semibold">
                            {{ $phone }}
                        </span>

                    </a>


                    <!-- WHATSAPP -->
                    <a href="https://wa.me/977{{ $whatsapp }}" target="_blank" rel="noopener noreferrer"
                        class="group border-r border-green-500/60 px-2 text-center">

                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border-2 border-green-500 bg-gradient-to-br from-green-800 to-black text-3xl shadow-[0_0_18px_rgba(34,197,94,0.25)] transition group-hover:-translate-y-1">
                            ◉
                        </div>

                        <h3 class="mt-3 font-bold">WhatsApp</h3>

                        <span
                            class="mt-3 block break-all rounded-full border border-green-500/50 bg-gradient-to-r from-green-800 to-green-950 px-2 py-3 text-sm font-semibold">
                            {{ $whatsapp }}
                        </span>

                    </a>


                    <!-- EMAIL -->
                    <a href="mailto:{{ $email }}" class="group border-r border-green-500/60 px-2 text-center">

                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border-2 border-green-500 bg-gradient-to-br from-green-800 to-black text-3xl shadow-[0_0_18px_rgba(34,197,94,0.25)] transition group-hover:-translate-y-1">
                            ✉
                        </div>

                        <h3 class="mt-3 font-bold">Email Us</h3>

                        <span
                            class="mt-3 block break-all rounded-full border border-green-500/50 bg-gradient-to-r from-green-800 to-green-950 px-2 py-3 text-xs font-semibold">
                            {{ $email }}
                        </span>

                    </a>


                    <!-- ADDRESS -->
                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="group px-2 text-center">

                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border-2 border-green-500 bg-gradient-to-br from-green-800 to-black text-3xl shadow-[0_0_18px_rgba(34,197,94,0.25)] transition group-hover:-translate-y-1">
                            📍
                        </div>

                        <h3 class="mt-3 font-bold">Visit Our Store</h3>

                        <span
                            class="mt-3 block rounded-full border border-green-500/50 bg-gradient-to-r from-green-800 to-green-950 px-2 py-3 text-xs font-semibold">
                            {{ $address }}
                        </span>

                    </a>

                </div>


                <!-- FIND US BUTTON -->
                <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer"
                    class="mt-10 inline-flex items-center gap-4 rounded-full border-[3px] border-lime-400 px-7 py-4 text-lg font-bold transition hover:bg-green-900 hover:shadow-[0_0_25px_rgba(34,197,94,0.35)] sm:text-xl">

                    <span class="text-3xl">📍</span>

                    Find Us on Map

                    <span class="ml-4 text-3xl">›</span>

                </a>

            </div>


            <!-- RIGHT SIDE -->
            <div
                class="rounded-[30px] border-2 border-green-500 bg-gradient-to-br from-green-900/80 to-[#00180d] p-3 shadow-[0_0_30px_rgba(0,255,80,0.18)] transition hover:shadow-[0_0_35px_rgba(0,255,80,0.3)] sm:p-4">

                <!-- YOUR SHOP IMAGE -->
                <div class="h-[280px] overflow-hidden rounded-2xl bg-[#0f2d22] sm:h-[400px] lg:h-[450px]">

                    <img src="{{ asset('images/map gajuri.png') }}" alt="BS Electronics Store"
                        class="h-full w-full object-cover transition duration-500 hover:scale-105">

                </div>


                <!-- LOCATION DETAILS -->
                <div class="flex flex-col justify-between gap-5 px-3 py-6 sm:flex-row sm:items-center">

                    <div class="flex items-center gap-3">

                        <span class="text-4xl">📍</span>

                        <div>
                            <h3 class="font-bold text-white">
                                {{ $address }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-300">
                                BS Electronics
                            </p>
                        </div>

                    </div>


                    <!-- GOOGLE MAPS LINK -->
                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer"
                        class="border-t border-green-500 pt-4 font-bold text-green-400 transition hover:text-white sm:border-l sm:border-t-0 sm:pl-5 sm:pt-0">

                        Open in Google Maps ↗

                    </a>

                </div>

            </div>

        </div>

    </section>
@endsection
