@extends('layouts.app')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = explode(' ', trim(auth()->user()->name))[0];

    // Share of all applications in each state (guards against dividing by zero)
    $percent = fn ($value) => $totalApplications > 0 ? round(($value / $totalApplications) * 100) : 0;

    $stats = [
        [
            'label' => 'Total Applications',
            'value' => $totalApplications,
            'note'  => 'All applications submitted',
            'icon'  => 'M9 4h6a1 1 0 011 1v1H8V5a1 1 0 011-1zM8 5H6a1 1 0 00-1 1v14a1 1 0 001 1h12a1 1 0 001-1V6a1 1 0 00-1-1h-2M9 12h6M9 16h4',
            'tile'  => 'bg-[#2E164E] text-white',
        ],
        [
            'label' => 'Awaiting Review',
            'value' => $pendingApplications,
            'note'  => $percent($pendingApplications) . '% still with employers',
            'icon'  => 'M12 7v5l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'tile'  => 'bg-amber-100 text-amber-700',
        ],
        [
            'label' => 'Shortlisted',
            'value' => $shortlistedApplications,
            'note'  => $percent($shortlistedApplications) . '% of your applications',
            'icon'  => 'M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4l-5.2 2.7 1-5.8L3.5 9.2l5.9-.9L12 3z',
            'tile'  => 'bg-blue-100 text-blue-700',
        ],
        [
            'label' => 'Accepted',
            'value' => $acceptedApplications,
            'note'  => $percent($acceptedApplications) . '% of your applications',
            'icon'  => 'M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'tile'  => 'bg-green-100 text-green-700',
        ],
    ];

    // Status colours for recent applications; unknown statuses fall back to grey
    $statusStyles = [
        'pending'      => 'bg-amber-50 text-amber-700 ring-amber-200',
        'submitted'    => 'bg-amber-50 text-amber-700 ring-amber-200',
        'under_review' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'shortlisted'  => 'bg-blue-50 text-blue-700 ring-blue-200',
        'interview'    => 'bg-blue-50 text-blue-700 ring-blue-200',
        'accepted'     => 'bg-green-50 text-green-700 ring-green-200',
        'approved'     => 'bg-green-50 text-green-700 ring-green-200',
        'rejected'     => 'bg-red-50 text-red-700 ring-red-200',
        'declined'     => 'bg-red-50 text-red-700 ring-red-200',
        'withdrawn'    => 'bg-gray-100 text-gray-600 ring-gray-200',
    ];

    $quickActions = [
        [
            'route' => 'student.opportunities.index',
            'title' => 'Browse Opportunities',
            'text'  => 'Find placements that match your programme',
            'icon'  => 'M4 7h16a1 1 0 011 1v11a1 1 0 01-1 1H4a1 1 0 01-1-1V8a1 1 0 011-1zM9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 13h18',
        ],
        [
            'route' => 'student.applications.index',
            'title' => 'My Applications',
            'text'  => 'Track the progress of each application',
            'icon'  => 'M9 4h6a1 1 0 011 1v1H8V5a1 1 0 011-1zM8 5H6a1 1 0 00-1 1v14a1 1 0 001 1h12a1 1 0 001-1V6a1 1 0 00-1-1h-2M9 12h6M9 16h4',
        ],
        [
            'route' => 'student.cvs.index',
            'title' => 'Manage CV Documents',
            'text'  => 'Upload and update your CVs',
            'icon'  => 'M14 3H7a1 1 0 00-1 1v16a1 1 0 001 1h10a1 1 0 001-1V7l-4-4zM14 3v4h4M9 13h6M9 17h6',
        ],
    ];
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- ============ Welcome banner ============ --}}
    <div class="relative overflow-hidden rounded-2xl bg-[#2E164E] px-6 py-8 text-white sm:px-8">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#E4A024]/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-48 w-48 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
                <h1 class="text-2xl font-bold sm:text-3xl">
                    {{ $greeting }}, {{ $firstName }}
                </h1>
                <p class="mt-2 max-w-xl text-sm text-white/70">
                    Here's an overview of your placement activities.
                    @if($acceptedApplications > 0)
                        Congratulations, you have
                        <span class="font-semibold text-[#E4A024]">{{ $acceptedApplications }} accepted {{ \Illuminate\Support\Str::plural('application', $acceptedApplications) }}</span>.
                    @elseif($totalApplications === 0)
                        Start by browsing the opportunities available to you.
                    @endif
                </p>
            </div>

            
        </div>
    </div>

    {{-- ============ Statistics ============ --}}
    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($stats as $stat)
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $stat['tile'] }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold text-[#2E164E]">{{ $stat['value'] }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $stat['note'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- ============ Recent applications + Quick actions ============ --}}
    <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">

        {{-- Recent applications --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex flex-col justify-between gap-3 border-b border-gray-200 px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Recent Applications</h2>
                    <p class="mt-1 text-sm text-gray-500">Your five most recent placement applications.</p>
                </div>

                <a href="{{ route('student.applications.index') }}"
                   class="inline-flex items-center gap-1 text-sm font-semibold text-[#2E164E] hover:text-[#E4A024]">
                    View All Applications <span aria-hidden="true" class="text-[#E4A024]">→</span>
                </a>
            </div>

            @forelse($recentApplications as $application)
                @php
                    $companyName = $application->opportunity->company->company_name ?? null;
                    $companyInitial = $companyName ? mb_strtoupper(mb_substr(trim($companyName), 0, 1)) : '?';
                    $statusClass = $statusStyles[$application->status] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
                @endphp

                <div class="flex flex-col gap-4 border-b border-gray-100 px-6 py-5 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#2E164E]/5 text-base font-bold text-[#2E164E]">
                            {{ $companyInitial }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-gray-900">
                                {{ $application->opportunity->title ?? 'Opportunity unavailable' }}
                            </h3>
                            <p class="truncate text-sm text-gray-500">
                                {{ $companyName ?? 'Company unavailable' }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-400">
                                Applied {{ $application->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                            {{ ucwords(str_replace('_', ' ', $application->status)) }}
                        </span>

                        <a href="{{ route('student.applications.show', $application) }}"
                           class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm font-semibold text-[#2E164E] hover:border-[#E4A024] hover:bg-[#E4A024]/5">
                            View
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E164E]/5 text-[#2E164E]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16a1 1 0 011 1v11a1 1 0 01-1 1H4a1 1 0 01-1-1V8a1 1 0 011-1zM9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 13h18" />
                        </svg>
                    </div>
                    <p class="mt-4 font-medium text-gray-700">No applications yet.</p>
                    <p class="mt-1 text-sm text-gray-500">Browse available placement opportunities to get started.</p>
                    
                </div>
            @endforelse
        </section>

        {{-- Quick actions --}}
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
            <p class="mt-1 text-sm text-gray-500">Jump straight to what you need.</p>

            <div class="mt-5 space-y-3">
                @foreach($quickActions as $action)
                    <a href="{{ route($action['route']) }}"
                       class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 hover:border-[#E4A024] hover:bg-[#E4A024]/5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#2E164E] text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-[#2E164E]">{{ $action['title'] }}</p>
                            <p class="text-xs text-gray-500">{{ $action['text'] }}</p>
                        </div>
                        <span class="text-[#E4A024]" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        </section>

    </div>

</div>
@endsection