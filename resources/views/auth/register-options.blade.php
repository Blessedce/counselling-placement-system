<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Create Your Account - {{ config('app.name', 'CPS') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-gray-900 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- ============ LEFT: Brand + illustration (desktop only) ============ --}}
    <aside class="relative hidden flex-col justify-between overflow-hidden bg-[#2E164E] p-12 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:self-start xl:p-16">

        {{-- Soft static decoration --}}
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#E4A024]/10"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-white/5"></div>

        {{-- Logo --}}
        <div class="relative flex items-center gap-4">
            <img
                src="{{ asset('images/zcasu.png') }}"
                alt="ZCAS University Logo"
                class="h-20 w-auto object-contain"
            >
            <div class="leading-tight">
                <p class="text-sm font-semibold">Counselling &amp; Placement System</p>
                <p class="text-xs text-white/60">ZCAS University</p>
            </div>
        </div>

        {{-- Illustration card --}}
        <div class="relative my-10">
            <div class="mx-auto max-w-xl overflow-hidden rounded-3xl bg-white p-4 shadow-2xl shadow-black/30">
                <video
                    id="register-choose-video"
                    class="block w-full rounded-2xl"
                    src="{{ asset('videos/login-illustration.mp4') }}"
                    poster="{{ asset('videos/login-illustration-poster.jpg') }}"
                    muted
                    loop
                    playsinline
                    preload="auto"
                    aria-hidden="true"
                ></video>
            </div>
        </div>

        {{-- Message --}}
        <div class="relative max-w-md">
            <span class="mb-4 block h-1 w-12 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-3xl font-bold leading-tight xl:text-4xl">
                One platform for students, employers and counsellors.
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-white/70">
                Connect, book counselling sessions, publish and apply for placement opportunities, all in one place.
            </p>
        </div>
    </aside>

    {{-- ============ RIGHT: Account type selection ============ --}}
    <main class="flex items-center justify-center px-6 py-12 sm:px-12">
        <div class="w-full max-w-md">

            {{-- Mobile logo --}}
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#2E164E] text-sm font-bold text-white">
                    CPS
                </div>
                <div class="leading-tight">
                    <p class="text-sm font-semibold text-[#2E164E]">Counselling &amp; Placement System</p>
                    <p class="text-xs font-medium text-[#E4A024]">ZCAS University</p>
                </div>
            </div>

            <div>
                <h2 class="text-3xl font-bold text-[#2E164E]">Create Your Account</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Select the account type you want to register.
                </p>
            </div>

            <div class="mt-8 space-y-4">

                {{-- Student Registration --}}
                <a
                    href="{{ route('register.student') }}"
                    class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#E4A024] hover:bg-[#E4A024]/5 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                >
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-white transition group-hover:bg-[#E4A024]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11.5v4.5c0 1.5 3.1 3 7 3s7-1.5 7-3v-4.5" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-base font-bold text-[#2E164E]">Student</h3>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">
                            Register to access placement opportunities,
                            applications and counselling services.
                        </p>
                    </div>
                    <span class="text-xl text-[#E4A024] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>

                {{-- Company Registration --}}
                <a
                    href="{{ route('register.company') }}"
                    class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#E4A024] hover:bg-[#E4A024]/5 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                >
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-white transition group-hover:bg-[#E4A024]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a1 1 0 011-1h9a1 1 0 011 1v16M15 9h4a1 1 0 011 1v11M3 21h18M8 8h3M8 12h3M8 16h3" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-base font-bold text-[#2E164E]">Company / Employer</h3>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">
                            Register your organisation to publish placement
                            opportunities and manage student applications.
                        </p>
                    </div>
                    <span class="text-xl text-[#E4A024] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>

                {{-- Counsellor Registration --}}
                <a
                    href="{{ route('register.counsellor') }}"
                    class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#E4A024] hover:bg-[#E4A024]/5 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                >
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-white transition group-hover:bg-[#E4A024]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12c0 4.4-4 8-9 8-1.5 0-2.9-.3-4.1-.9L3 20l1.3-3.6C3.5 15.1 3 13.6 3 12c0-4.4 4-8 9-8s9 3.6 9 8z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-base font-bold text-[#2E164E]">Counsellor</h3>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">
                            Register as a counsellor to manage student
                            appointments and provide guidance.
                        </p>
                    </div>
                    <span class="text-xl text-[#E4A024] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>

            </div>

            {{-- Sign in --}}
            <div class="mt-8 border-t border-gray-200 pt-6 text-center">
                <p class="text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}"
                       class="font-semibold text-[#2E164E] underline decoration-[#E4A024] decoration-2 underline-offset-4 transition hover:text-[#E4A024]">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </main>
</div>

{{-- Play the illustration unless the user prefers reduced motion --}}
<script>
    (function () {
        var v = document.getElementById('register-choose-video');
        if (!v) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            v.removeAttribute('autoplay');
            v.pause();
            return;
        }
        var p = v.play();
        if (p && p.catch) p.catch(function () {});
    })();
</script>
</body>
</html>