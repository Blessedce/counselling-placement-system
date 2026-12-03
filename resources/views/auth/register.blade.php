<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Student Registration - {{ config('app.name', 'CPS') }}</title>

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
                    id="register-video"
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
                Take the first step toward your future.
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-white/70">
                Create your account to book counselling sessions, explore placement opportunities and track your progress, all in one place.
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
                <h2 class="text-3xl font-bold text-[#2E164E]">Student Registration</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Create your ZCASU Counselling and Placement System account.
                </p>
            </div>

            <form method="POST" action="{{ route('register.student') }}" class="mt-8 space-y-8">
                @csrf

                {{-- ============ Personal Information ============ --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#2E164E] text-xs font-bold text-white">1</span>
                        <h3 class="text-base font-semibold text-[#2E164E]">Personal Information</h3>
                    </div>

                    {{-- Full name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Enter your full name"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Student number --}}
                    <div>
                        <label for="student_number" class="block text-sm font-medium text-gray-700">Student Registration Number</label>
                        <input
                            id="student_number"
                            type="text"
                            name="student_number"
                            value="{{ old('student_number') }}"
                            required
                            autocomplete="off"
                            placeholder="Enter your student number"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('student_number')" class="mt-2" />
                    </div>

                    {{-- Automatically generated email preview --}}
                    <div>
                        <label for="email_preview" class="block text-sm font-medium text-gray-700">Official ZCASU Email Address</label>
                        <input
                            id="email_preview"
                            type="text"
                            readonly
                            tabindex="-1"
                            placeholder="Your ZCASU email will appear here"
                            class="mt-1.5 block w-full cursor-default rounded-xl border border-dashed border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-[#2E164E] placeholder-gray-400 focus:outline-none"
                        >
                        <p class="mt-2 text-xs text-gray-500">
                            Your official
                            <span class="font-semibold text-[#2E164E]">@zcasu.edu.zm</span>
                            email is automatically generated using your student number.
                        </p>
                    </div>
                </section>

                {{-- ============ Education Information ============ --}}
                <section class="space-y-5 border-t border-gray-200 pt-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#2E164E] text-xs font-bold text-white">2</span>
                        <h3 class="text-base font-semibold text-[#2E164E]">Education Information</h3>
                    </div>

                    {{-- Education status --}}
                    <div>
                        <label for="education_status" class="block text-sm font-medium text-gray-700">Education Status</label>
                        <select
                            id="education_status"
                            name="education_status"
                            required
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                            <option value="">Select your education status</option>
                            <option value="currently_studying" @selected(old('education_status', 'currently_studying') === 'currently_studying')>
                                Currently Studying
                            </option>
                            <option value="graduated" @selected(old('education_status') === 'graduated')>
                                Already Graduated
                            </option>
                        </select>
                        <x-input-error :messages="$errors->get('education_status')" class="mt-2" />
                    </div>

                    {{-- Faculty --}}
                    <div>
                        <label for="faculty" class="block text-sm font-medium text-gray-700">Faculty</label>
                        <input
                            id="faculty"
                            type="text"
                            name="faculty"
                            value="{{ old('faculty') }}"
                            required
                            placeholder="Enter your faculty"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('faculty')" class="mt-2" />
                    </div>

                    {{-- Programme --}}
                    <div>
                        <label for="programme" class="block text-sm font-medium text-gray-700">Programme of Study</label>
                        <input
                            id="programme"
                            type="text"
                            name="programme"
                            value="{{ old('programme') }}"
                            required
                            placeholder="e.g. Bachelor of Software Engineering"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('programme')" class="mt-2" />
                    </div>

                    {{-- Currently studying fields (no display utility on this wrapper so the "hidden" attribute works) --}}
                    <div id="currently_studying_fields">
                        <label for="year_of_study" class="block text-sm font-medium text-gray-700">Current Year of Study</label>
                        <select
                            id="year_of_study"
                            name="year_of_study"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                            <option value="">Select your current year</option>
                            @for ($year = 1; $year <= 5; $year++)
                                <option value="{{ $year }}" @selected(old('year_of_study') == $year)>
                                    Year {{ $year }}
                                </option>
                            @endfor
                        </select>
                        <x-input-error :messages="$errors->get('year_of_study')" class="mt-2" />
                    </div>

                    {{-- Graduated fields (no display utility on this wrapper so the "hidden" attribute works) --}}
                    <div id="graduated_fields">
                        <label for="graduation_year" class="block text-sm font-medium text-gray-700">Year of Graduation</label>
                        <input
                            id="graduation_year"
                            type="number"
                            name="graduation_year"
                            value="{{ old('graduation_year') }}"
                            min="1980"
                            max="{{ date('Y') + 10 }}"
                            placeholder="e.g. 2026"
                            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20"
                        >
                        <x-input-error :messages="$errors->get('graduation_year')" class="mt-2" />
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
                    Create Student Account
                </button>
            </form>

            {{-- Sign in link --}}
            <div class="mt-8 border-t border-gray-200 pt-6 text-center">
                <p class="text-sm text-gray-600">
                    Already registered?
                    <a href="{{ route('login') }}"
                       class="font-semibold text-[#2E164E] underline decoration-[#E4A024] decoration-2 underline-offset-4 transition hover:text-[#E4A024]">
                        Sign in here
                    </a>
                </p>
            </div>
        </div>
    </main>
</div>

{{-- Form behaviour (unchanged logic): email preview + education status toggling --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const studentNumber = document.getElementById('student_number');
        const emailPreview = document.getElementById('email_preview');
        const educationStatus = document.getElementById('education_status');

        const studyingFields = document.getElementById('currently_studying_fields');
        const graduatedFields = document.getElementById('graduated_fields');

        const yearOfStudy = document.getElementById('year_of_study');
        const graduationYear = document.getElementById('graduation_year');

        function updateEmailPreview() {
            const number = studentNumber.value.trim().toLowerCase();

            emailPreview.value = number
                ? number + '@zcasu.edu.zm'
                : '';
        }

        function updateEducationFields() {
            const isStudying = educationStatus.value === 'currently_studying';

            studyingFields.hidden = !isStudying;
            graduatedFields.hidden = isStudying;

            yearOfStudy.disabled = !isStudying;
            yearOfStudy.required = isStudying;

            graduationYear.disabled = isStudying;
            graduationYear.required = !isStudying;
        }

        studentNumber.addEventListener('input', updateEmailPreview);
        educationStatus.addEventListener('change', updateEducationFields);

        updateEmailPreview();
        updateEducationFields();
    });
</script>

{{-- Play the illustration unless the user prefers reduced motion --}}
<script>
    (function () {
        var v = document.getElementById('register-video');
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