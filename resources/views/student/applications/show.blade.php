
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
        'withdrawn'    => 'bg-gray-100 text-gray-600',
    ];

    $label = fn ($value) => ucfirst(str_replace('_', ' ', (string) $value));

    $badgeClass = $statusClasses[$application->status] ?? 'bg-gray-100 text-gray-700';

    $companyName = $application->opportunity->company->company_name ?? 'Company';
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Back navigation --}}
    <a href="{{ route('student.applications.index') }}"
       class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] hover:text-[#E4A024]">
        <span aria-hidden="true">←</span>
        Back to My Applications
    </a>

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            Application Details
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            Review your submitted application and follow its progress.
        </p>
    </div>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

        {{-- Main application information --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Opportunity summary --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 bg-[#2E164E]/[0.03] p-6">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-lg font-bold text-white">
                            {{ mb_strtoupper(mb_substr(trim($companyName), 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <h2 class="text-xl font-bold leading-snug text-[#2E164E]">
                                {{ $application->opportunity->title }}
                            </h2>

                            <p class="mt-1 text-sm font-medium text-gray-600">
                                {{ $companyName }}
                            </p>

                            <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
                                {{ $label($application->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6">

                    <h3 class="text-base font-bold text-[#2E164E]">
                        Application Information
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                Date Submitted
                            </p>

                            <p class="mt-2 text-sm font-semibold text-gray-900">
                                {{ $application->created_at->format('d M Y') }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $application->created_at->format('H:i') }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                CV Submitted
                            </p>

                            <p class="mt-2 break-words text-sm font-semibold text-gray-900">
                                {{ $application->cvDocument->original_filename ?? 'Not available' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-7 border-t border-gray-100 pt-6">
                        <h3 class="text-base font-bold text-[#2E164E]">
                            Your Cover Letter
                        </h3>

                        <div class="mt-3 rounded-xl border border-gray-100 bg-gray-50 p-5">
                            <p class="whitespace-pre-line text-sm leading-7 text-gray-700">{{ $application->cover_letter ?: 'No cover letter was submitted with this application.' }}</p>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Company feedback --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E4A024]/15 text-[#8a5c0a]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-8 7 3.5-3H19a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-[#2E164E]">
                            Feedback from Company
                        </h3>
                        <p class="text-xs text-gray-500">
                            Comments and updates shared by the company
                        </p>
                    </div>
                </div>

                @if($application->company_feedback)
                    <div class="mt-5 rounded-xl border border-[#E4A024]/30 bg-[#E4A024]/[0.06] p-5">
                        <p class="whitespace-pre-line text-sm leading-7 text-gray-700">{{ $application->company_feedback }}</p>
                    </div>

                    @if($application->reviewed_at)
                        <p class="mt-3 text-xs text-gray-500">
                            Last updated {{ $application->reviewed_at->format('d M Y, H:i') }}
                        </p>
                    @endif
                @else
                    <div class="mt-5 rounded-xl border border-dashed border-gray-200 bg-gray-50 px-5 py-6 text-center">
                        <p class="text-sm font-medium text-gray-700">
                            No feedback yet
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            The company has not provided feedback yet. Check back later for updates.
                        </p>
                    </div>
                @endif

            </section>

        </div>

        {{-- Application status sidebar --}}
        <aside class="space-y-6">

            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

                <h3 class="text-lg font-bold text-[#2E164E]">
                    Application Status
                </h3>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    This is the current progress of your application.
                </p>

                <div class="mt-5 rounded-xl border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Current status
                    </p>

                    <span class="mt-3 inline-flex rounded-full px-3 py-1.5 text-sm font-semibold {{ $badgeClass }}">
                        {{ $label($application->status) }}
                    </span>
                </div>

                <div class="mt-5">
                    <p class="text-sm leading-6 text-gray-600">
                        Your application status will be updated as the company reviews your application.
                    </p>
                </div>

                @if(!in_array($application->status, ['accepted', 'rejected', 'withdrawn']))
                    <div class="mt-6 border-t border-gray-100 pt-5">

                        <h4 class="text-sm font-semibold text-gray-900">
                            Withdraw Application
                        </h4>

                        <p class="mt-1 text-xs leading-5 text-gray-500">
                            You may withdraw this application if you no longer wish to be considered.
                        </p>

                        <form method="POST"
                              action="{{ route('student.applications.withdraw', $application) }}"
                              onsubmit="return confirm('Are you sure you want to withdraw this application? This action cannot be undone.');"
                              class="mt-4">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="w-full rounded-lg border border-red-200 bg-white px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                Withdraw Application
                            </button>
                        </form>

                    </div>
                @endif

            </section>

            {{-- Submission reference --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-bold text-[#2E164E]">
                    Submission Reference
                </h3>

                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2E164E]">
                    #{{ $application->id }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Keep this reference for your records.
                </p>
            </section>

        </aside>

    </div>
</div>
@endsection
