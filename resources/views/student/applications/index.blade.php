
@extends('layouts.app')

@section('content')
@php
    $statusClasses = [
        'submitted'    => 'bg-gray-100 text-gray-700',
        'under_review' => 'bg-sky-50 text-sky-700',
        'shortlisted'  => 'bg-purple-50 text-purple-800',
        'interview'    => 'bg-amber-50 text-amber-800',
        'offered'      => 'bg-green-50 text-green-700',
        'accepted'     => 'bg-green-100 text-green-800',
        'rejected'     => 'bg-red-50 text-red-700',
        'withdrawn'    => 'bg-gray-100 text-gray-500',
    ];

    $label = fn ($value) => ucfirst(str_replace('_', ' ', (string) $value));
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                My Applications
            </h1>
            <p class="mt-2 text-sm text-gray-600">
                Keep track of your placement applications and their progress.
            </p>
        </div>

        @if($applications->isNotEmpty() && method_exists($applications, 'total'))
            <span class="inline-flex w-fit items-center rounded-full bg-[#2E164E]/5 px-4 py-1.5 text-sm font-semibold text-[#2E164E]">
                {{ $applications->total() }}
                {{ \Illuminate\Support\Str::plural('application', $applications->total()) }}
            </span>
        @endif
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($applications->isEmpty())

        {{-- Empty state --}}
        <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E164E]/5 text-[#2E164E]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 11h8M8 15h5M6 3h9l4 4v13a1 1 0 01-1 1H6a1 1 0 01-1-1V4a1 1 0 011-1zM15 3v4h4" />
                </svg>
            </div>

            <h2 class="mt-4 text-lg font-semibold text-gray-900">
                You haven't applied for any opportunities yet
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Explore available placements and take the next step in your career.
            </p>

            <a href="{{ route('student.opportunities.index') }}"
               class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[#2E164E] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#3d2065]">
                Browse Opportunities
                <span class="text-[#E4A024]" aria-hidden="true">→</span>
            </a>
        </div>

    @else

        {{-- Application cards --}}
        <div class="space-y-4">
            @foreach($applications as $application)
                @php
                    $companyName = $application->opportunity->company->company_name ?? 'Company';
                    $companyInitial = mb_strtoupper(mb_substr(trim($companyName), 0, 1));
                    $badgeClass = $statusClasses[$application->status] ?? 'bg-gray-100 text-gray-700';
                @endphp

                <article class="rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:border-[#E4A024]">

                    <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        {{-- Application information --}}
                        <div class="flex min-w-0 items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-lg font-bold text-white">
                                {{ $companyInitial }}
                            </div>

                            <div class="min-w-0">
                                <h2 class="text-base font-semibold text-[#2E164E] sm:text-lg">
                                    {{ $application->opportunity->title }}
                                </h2>

                                <p class="mt-1 text-sm font-medium text-gray-600">
                                    {{ $companyName }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-500">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="16" rx="2" />
                                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" />
                                        </svg>
                                        Applied {{ $application->created_at->format('d M Y') }}
                                    </span>

                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $label($application->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Status and action --}}
                        <div class="flex shrink-0 flex-row items-center justify-between gap-4 border-t border-gray-100 pt-4 sm:flex-col sm:items-end sm:border-0 sm:pt-0">
                            <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $badgeClass }}">
                                {{ $label($application->status) }}
                            </span>

                            <a href="{{ route('student.applications.show', $application) }}"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-[#2E164E] px-4 py-2 text-sm font-semibold text-[#2E164E] hover:bg-[#2E164E] hover:text-white">
                                View Application
                                <span aria-hidden="true" class="text-[#E4A024]">→</span>
                            </a>
                        </div>

                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $applications->links() }}
        </div>

    @endif

</div>
@endsection
