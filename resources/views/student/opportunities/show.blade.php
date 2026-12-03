@extends('layouts.app')

@section('content')
@php
    $label = fn ($value) => ucfirst(str_replace('_', ' ', (string) $value));

    $companyName = $opportunity->company->company_name ?? 'Company';
    $companyInitial = mb_strtoupper(mb_substr(trim($companyName), 0, 1));

    $deadline = $opportunity->application_deadline;
    $daysLeft = $deadline
        ? (int) now()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false)
        : null;

    $details = [
        ['label' => 'Location',            'value' => $opportunity->location ?? 'Not specified',
         'icon'  => 'M12 21s-7-6.2-7-11.5A7 7 0 0112 2.5a7 7 0 017 7C19 14.8 12 21 12 21zM12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z'],
        ['label' => 'Work arrangement',    'value' => $label($opportunity->work_type),
         'icon'  => 'M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6h-6v6H4a1 1 0 01-1-1v-9.5z'],
        ['label' => 'Positions available', 'value' => $opportunity->number_of_positions,
         'icon'  => 'M16 19v-1a4 4 0 00-4-4H7a4 4 0 00-4 4v1M9.5 10a3 3 0 100-6 3 3 0 000 6zM21 19v-1a4 4 0 00-3-3.87M16 4.13a3 3 0 010 5.74'],
        ['label' => 'Salary',              'value' => $opportunity->salary_range ?? 'Not specified',
         'icon'  => 'M12 3v18M16.5 7.5c0-1.7-2-3-4.5-3s-4.5 1.3-4.5 3 2 2.6 4.5 3 4.5 1.3 4.5 3-2 3-4.5 3-4.5-1.3-4.5-3'],
        ['label' => 'Application deadline','value' => $deadline?->format('d M Y') ?? 'Not specified',
         'icon'  => 'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
    ];
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Back link --}}
    <a href="{{ route('student.opportunities.index') }}"
       class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-[#2E164E] hover:text-[#E4A024]">
        <span aria-hidden="true">&larr;</span> Back to opportunities
    </a>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ============ Header banner ============ --}}
    <div class="relative overflow-hidden rounded-2xl bg-[#2E164E] px-6 py-8 text-white sm:px-8">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#E4A024]/10"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white text-2xl font-bold text-[#2E164E]">
                {{ $companyInitial }}
            </div>
            <div class="min-w-0">
                <span class="inline-block rounded-full bg-[#E4A024] px-3 py-1 text-xs font-semibold text-[#2E164E]">
                    {{ $label($opportunity->employment_type) }}
                </span>
                <h1 class="mt-2 text-2xl font-bold leading-tight sm:text-3xl">{{ $opportunity->title }}</h1>
                <p class="mt-1 text-sm text-white/70">{{ $companyName }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- ============ LEFT: description ============ --}}
        <section class="space-y-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">

            <div>
                <h2 class="flex items-center gap-2 text-lg font-semibold text-[#2E164E]">
                    <span class="h-5 w-1 rounded-full bg-[#E4A024]"></span>
                    Opportunity Description
                </h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $opportunity->description }}</p>
            </div>

            @if($opportunity->responsibilities)
                <div class="border-t border-gray-100 pt-8">
                    <h2 class="flex items-center gap-2 text-lg font-semibold text-[#2E164E]">
                        <span class="h-5 w-1 rounded-full bg-[#E4A024]"></span>
                        Responsibilities
                    </h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $opportunity->responsibilities }}</p>
                </div>
            @endif

            @if($opportunity->requirements)
                <div class="border-t border-gray-100 pt-8">
                    <h2 class="flex items-center gap-2 text-lg font-semibold text-[#2E164E]">
                        <span class="h-5 w-1 rounded-full bg-[#E4A024]"></span>
                        Requirements
                    </h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $opportunity->requirements }}</p>
                </div>
            @endif
        </section>

        {{-- ============ RIGHT: details + apply ============ --}}
        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">

            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Opportunity Details</h2>

                <dl class="mt-5 space-y-4">
                    @foreach($details as $detail)
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#2E164E]/5 text-[#2E164E]">
                                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $detail['icon'] }}" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">{{ $detail['label'] }}</dt>
                                <dd class="mt-0.5 text-sm font-medium text-gray-900">{{ $detail['value'] }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>

                {{-- Deadline hint --}}
                @if($deadline)
                    <div class="mt-5">
                        @if($daysLeft < 0)
                            <p class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600">
                                The application deadline has passed.
                            </p>
                        @elseif($daysLeft <= 7)
                            <p class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">
                                {{ $daysLeft === 0 ? 'Applications close today.' : 'Applications close in ' . $daysLeft . ' ' . \Illuminate\Support\Str::plural('day', $daysLeft) . '.' }}
                            </p>
                        @endif
                    </div>
                @endif

                {{-- Apply / already applied --}}
                <div class="mt-6 border-t border-gray-100 pt-6">
                    @if($hasApplied)
                        <div class="flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>You have already applied for this opportunity.</span>
                        </div>
                    @else
                        <a href="{{ route('student.opportunities.apply', $opportunity) }}"
                           class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#2E164E] px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#2E164E]/20 hover:bg-[#3d2065] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/40">
                            Apply Now <span aria-hidden="true" class="text-[#E4A024]">→</span>
                        </a>
                    @endif
                </div>
            </section>

        </aside>
    </div>

</div>
@endsection