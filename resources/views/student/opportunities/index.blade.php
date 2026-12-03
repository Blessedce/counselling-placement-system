@extends('layouts.app')

@section('content')
@php
    $label = fn ($value) => ucfirst(str_replace('_', ' ', (string) $value));
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">Placement Opportunities</h1>
            <p class="mt-2 text-sm text-gray-600">
                Explore internships, industrial attachments and career opportunities.
            </p>
        </div>

        @if($opportunities->isNotEmpty() && method_exists($opportunities, 'total'))
            <span class="inline-flex w-fit items-center rounded-full bg-[#2E164E]/5 px-4 py-1.5 text-sm font-semibold text-[#2E164E]">
                {{ $opportunities->total() }} {{ \Illuminate\Support\Str::plural('opportunity', $opportunities->total()) }} available
            </span>
        @endif
    </div>

    @if($opportunities->isEmpty())

        {{-- Empty state --}}
        <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E164E]/5 text-[#2E164E]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16a1 1 0 011 1v11a1 1 0 01-1 1H4a1 1 0 01-1-1V8a1 1 0 011-1zM9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 13h18" />
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">No opportunities available</h3>
            <p class="mt-2 text-sm text-gray-500">Please check again later for new opportunities.</p>
        </div>

    @else

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($opportunities as $opportunity)
                @php
                    $companyName = $opportunity->company->company_name ?? 'Company';
                    $companyInitial = mb_strtoupper(mb_substr(trim($companyName), 0, 1));

                    // Deadline badge: closed / closing soon / open
                    $deadline = $opportunity->application_deadline;
                    $daysLeft = $deadline
                        ? (int) now()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false)
                        : null;
                @endphp

                <article class="flex flex-col rounded-2xl border border-gray-200 bg-white shadow-sm hover:border-[#E4A024]">

                    <div class="flex-1 p-6">

                        {{-- Company + employment type --}}
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-base font-bold text-white">
                                    {{ $companyInitial }}
                                </div>
                                <p class="truncate text-sm font-medium text-gray-600">{{ $companyName }}</p>
                            </div>

                            <span class="shrink-0 rounded-full bg-[#E4A024]/15 px-2.5 py-1 text-xs font-semibold text-[#8a5c0a]">
                                {{ $label($opportunity->employment_type) }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h2 class="mt-4 text-lg font-semibold leading-snug text-[#2E164E]">
                            {{ $opportunity->title }}
                        </h2>

                        {{-- Meta --}}
                        <ul class="mt-3 space-y-1.5 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11.5A7 7 0 0112 2.5a7 7 0 017 7C19 14.8 12 21 12 21zM12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                </svg>
                                <span class="sr-only">Location:</span>
                                {{ $opportunity->location ?? 'Not specified' }}
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6h-6v6H4a1 1 0 01-1-1v-9.5z" />
                                </svg>
                                <span class="sr-only">Work arrangement:</span>
                                {{ $label($opportunity->work_type) }}
                            </li>
                        </ul>

                        {{-- Description --}}
                        <p class="mt-4 text-sm leading-relaxed text-gray-500">
                            {{ \Illuminate\Support\Str::limit($opportunity->description, 120) }}
                        </p>
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-6 py-4">
                        <div class="text-xs">
                            @if($deadline)
                                @if($daysLeft < 0)
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 font-semibold text-gray-600">
                                        Closed {{ $deadline->format('d M Y') }}
                                    </span>
                                @elseif($daysLeft <= 7)
                                    <span class="rounded-full bg-red-50 px-2.5 py-1 font-semibold text-red-700">
                                        {{ $daysLeft === 0 ? 'Closes today' : 'Closes in ' . $daysLeft . ' ' . \Illuminate\Support\Str::plural('day', $daysLeft) }}
                                    </span>
                                @else
                                    <span class="text-gray-500">
                                        Deadline <span class="font-semibold text-gray-700">{{ $deadline->format('d M Y') }}</span>
                                    </span>
                                @endif
                            @else
                                <span class="text-gray-400">No deadline</span>
                            @endif
                        </div>

                        <a href="{{ route('student.opportunities.show', $opportunity) }}"
                           class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#2E164E] px-4 py-2 text-sm font-semibold text-white hover:bg-[#3d2065]">
                            View <span aria-hidden="true" class="text-[#E4A024]">→</span>
                        </a>
                    </div>

                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $opportunities->links() }}
        </div>

    @endif

</div>
@endsection