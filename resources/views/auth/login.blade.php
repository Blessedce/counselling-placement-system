<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In - {{ config('app.name', 'CPS') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-gray-900 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- ============ LEFT: Brand + illustration (desktop only) ============ --}}
    <aside class="relative hidden flex-col justify-between overflow-hidden bg-[#2E164E] p-12 text-white lg:flex xl:p-16">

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
                    id="login-video"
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
                Your career journey starts with a conversation.
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-white/70">
                Book counselling sessions, explore placement opportunities and track your progress, all in one place.
            </p>
        </div>
    </aside>

    {{-- ============ RIGHT: Form ============ --}}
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
                <h2 class="text-3xl font-bold text-[#2E164E]">Welcome back</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Sign in to your Counselling and Placement System account.
                </p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mt-5" :status="session('status')" />

            @if (session('success'))
                <div class="mt-5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Enter your registered email"
                        class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                    >
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                    <p class="mt-2 text-xs text-gray-500">
                        Students must use their official
                        <span class="font-semibold text-[#2E164E]">@zcasu.edu.zm</span>
                        email address.
                    </p>
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs font-medium text-[#2E164E] underline-offset-4 transition hover:text-[#E4A024] hover:underline">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <div class="relative mt-1.5">
                        <input
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            :type="show ? 'text' : 'password'"
                            type="password"
                            class="block w-full rounded-xl border border-gray-300 bg-white py-3 pl-4 pr-16 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <button
                            type="button"
                            @click="show = !show"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-[#2E164E] transition hover:text-[#E4A024] focus:outline-none"
                            :aria-label="show ? 'Hide password' : 'Show password'"
                            x-text="show ? 'Hide' : 'Show'"
                        >Show</button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Remember me --}}
                <label for="remember_me" class="inline-flex cursor-pointer items-center">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-[#2E164E] focus:ring-[#E4A024]"
                    >
                    <span class="ms-2 text-sm text-gray-600">Remember me</span>
                </label>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#2E164E] px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#2E164E]/20 transition hover:bg-[#3d2065] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/40"
                >
                    Sign In
                </button>
            </form>

            {{-- Register --}}
            <div class="mt-8 border-t border-gray-200 pt-6 text-center">
                <p class="text-sm text-gray-600">
                    Don't have a student account?
                    <a href="{{ route('register') }}"
                       class="font-semibold text-[#2E164E] underline decoration-[#E4A024] decoration-2 underline-offset-4 transition hover:text-[#E4A024]">
                        Register here
                    </a>
                </p>
            </div>

            {{-- <p class="mt-8 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} ZCAS University &middot; Counselling and Placement System
            </p> --}}
        </div>
    </main>
</div>

{{-- Play the illustration unless the user prefers reduced motion --}}
<script>
    (function () {
        var v = document.getElementById('login-video');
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