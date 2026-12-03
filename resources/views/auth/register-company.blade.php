<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Company Registration - {{ config('app.name', 'CPS') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-gray-900 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- ============ LEFT: Brand + illustration (desktop only, stays in view while the form scrolls) ============ --}}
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
                    id="register-company-video"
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
                Find the talent that will shape your future.
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-white/70">
                Publish placement opportunities, review applications and connect with ZCAS University students, all in one place.
            </p>
        </div>
    </aside>

    {{-- ============ RIGHT: Form ============ --}}
    <main class="flex items-start justify-center px-6 py-12 sm:px-12 lg:py-16">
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
                <h2 class="text-3xl font-bold text-[#2E164E]">Company Registration</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Register your organisation to connect with students and publish placement opportunities.
                </p>
            </div>

            {{-- Verification notice --}}
            <div class="mt-6 flex gap-3 rounded-xl border border-[#E4A024]/40 bg-[#E4A024]/10 p-4">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#E4A024]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                </svg>
                <p class="text-sm text-[#2E164E]">
                    <strong>Important:</strong> Company accounts require administrator verification before you can publish opportunities or access company services.
                </p>
            </div>

            <form method="POST" action="{{ route('register.company.store') }}" class="mt-8 space-y-8">
                @csrf

                {{-- ============ Company Information ============ --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#2E164E] text-xs font-bold text-white">1</span>
                        <h3 class="text-base font-semibold text-[#2E164E]">Company Information</h3>
                    </div>

                    {{-- Company name --}}
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700">Company Name</label>
                        <input
                            id="company_name"
                            name="company_name"
                            type="text"
                            value="{{ old('company_name') }}"
                            required
                            placeholder="Enter your company name"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                    </div>

                    {{-- Registration number --}}
                    <div>
                        <label for="registration_number" class="block text-sm font-medium text-gray-700">Company Registration Number</label>
                        <input
                            id="registration_number"
                            name="registration_number"
                            type="text"
                            value="{{ old('registration_number') }}"
                            required
                            placeholder="Enter your registration number"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('registration_number')" class="mt-2" />
                    </div>

                    {{-- Industry --}}
                    <div>
                        <label for="industry" class="block text-sm font-medium text-gray-700">Industry</label>
                        <select
                            id="industry"
                            name="industry"
                            required
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                            <option value="">Select industry</option>
                            @foreach ([
                                'Information Technology',
                                'Accounting and Finance',
                                'Banking and Insurance',
                                'Education',
                                'Healthcare',
                                'Engineering and Construction',
                                'Manufacturing',
                                'Agriculture',
                                'Hospitality and Tourism',
                                'Retail and Trade',
                                'Telecommunications',
                                'Government and Public Sector',
                                'Non-Governmental Organisation',
                                'Other'
                            ] as $industry)
                                <option value="{{ $industry }}" @selected(old('industry') === $industry)>
                                    {{ $industry }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('industry')" class="mt-2" />
                    </div>
                </section>

                {{-- ============ Contact Information ============ --}}
                <section class="space-y-5 border-t border-gray-200 pt-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#2E164E] text-xs font-bold text-white">2</span>
                        <h3 class="text-base font-semibold text-[#2E164E]">Contact Information</h3>
                    </div>

                    {{-- Contact person --}}
                    <div>
                        <label for="contact_person" class="block text-sm font-medium text-gray-700">Contact Person's Full Name</label>
                        <input
                            id="contact_person"
                            name="contact_person"
                            type="text"
                            value="{{ old('contact_person') }}"
                            required
                            placeholder="Enter the contact person's full name"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('contact_person')" class="mt-2" />
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Business Email Address</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="name@company.com"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            required
                            placeholder="Enter a contact phone number"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    {{-- Website --}}
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700">
                            Company Website <span class="font-normal text-gray-400">(Optional)</span>
                        </label>
                        <input
                            id="website"
                            name="website"
                            type="url"
                            value="{{ old('website') }}"
                            placeholder="https://example.com"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('website')" class="mt-2" />
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Physical Address</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            required
                            placeholder="Enter your company's physical address"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >{{ old('address') }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>
                </section>

                {{-- ============ Account Security ============ --}}
                <section class="space-y-5 border-t border-gray-200 pt-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#2E164E] text-xs font-bold text-white">3</span>
                        <h3 class="text-base font-semibold text-[#2E164E]">Account Security</h3>
                    </div>

                    {{-- Password --}}
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="relative mt-1.5">
                            <input
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create a password"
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

                    {{-- Confirm password --}}
                    <div x-data="{ show: false }">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <div class="relative mt-1.5">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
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
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </section>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#2E164E] px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#2E164E]/20 transition hover:bg-[#3d2065] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/40"
                >
                    Submit Registration
                </button>
            </form>

            {{-- Back link --}}
            <div class="mt-8 border-t border-gray-200 pt-6 text-center">
                <p class="text-sm text-gray-600">
                    Not a company?
                    <a href="{{ route('register') }}"
                       class="font-semibold text-[#2E164E] underline decoration-[#E4A024] decoration-2 underline-offset-4 transition hover:text-[#E4A024]">
                        Back to account types
                    </a>
                </p>
            </div>
        </div>
    </main>
</div>

{{-- Play the illustration unless the user prefers reduced motion --}}
<script>
    (function () {
        var v = document.getElementById('register-company-video');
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