 @extends('layouts.app')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = explode(' ', trim(auth()->user()->name))[0];

    $stats = [
        [
            'label' => 'Total Opportunities',
            'value' => $totalOpportunities,
            'note' => 'All opportunities created',
            'icon' => 'M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7M9 12h6',
            'tile' => 'bg-[#2E164E] text-white',
            'link' => route('company.opportunities.index'),
            'link_text' => 'View opportunities',
        ],
        [
            'label' => 'Open Opportunities',
            'value' => $openOpportunities,
            'note' => 'Currently accepting applications',
            'icon' => 'M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'tile' => 'bg-green-100 text-green-700',
            'link' => route('company.opportunities.index'),
            'link_text' => 'Manage opportunities',
        ],
        [
            'label' => 'Total Applications',
            'value' => $totalApplications,
            'note' => 'Applications received',
            'icon' => 'M8 7h8M8 11h8M8 15h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z',
            'tile' => 'bg-blue-100 text-blue-700',
            'link' => route('company.applications.index'),
            'link_text' => 'View applications',
        ],
        [
            'label' => 'Awaiting Review',
            'value' => $pendingApplications,
            'note' => 'Applications needing attention',
            'icon' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
            'tile' => 'bg-amber-100 text-amber-700',
            'link' => route('company.applications.index'),
            'link_text' => 'Review applications',
        ],
    ];
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Welcome banner --}}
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
                    Welcome to your company dashboard. Manage your placement opportunities and keep track of student applications.
                    @if($pendingApplications > 0)
                        You have
                        <span class="font-semibold text-[#E4A024]">
                            {{ $pendingApplications }}
                            {{ \Illuminate\Support\Str::plural('application', $pendingApplications) }}
                        </span>
                        waiting for review.
                    @else
                        You're all caught up with application reviews.
                    @endif
                </p>
            </div>

        </div>
    </div>

    {{-- Statistics --}}
    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($stats as $stat)
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#E4A024] hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <p class="text-sm font-medium text-gray-500">
                        {{ $stat['label'] }}
                    </p>

                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $stat['tile'] }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                        </svg>
                    </span>
                </div>

                <p class="mt-3 text-3xl font-bold text-[#2E164E]">
                    {{ $stat['value'] }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    {{ $stat['note'] }}
                </p>

                <a href="{{ $stat['link'] }}"
                   class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-[#2E164E] transition hover:text-[#E4A024]">
                    {{ $stat['link_text'] }}
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Quick actions --}}
    <div class="mt-8">
        <div class="mb-5">
            <span class="mb-2 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h2 class="text-xl font-bold text-[#2E164E]">Quick Actions</h2>
            <p class="mt-1 text-sm text-gray-500">
                Shortcuts to help you manage your recruitment activities.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

            <a href="{{ route('company.opportunities.create') }}"
               class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#E4A024] hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-white transition group-hover:bg-[#E4A024] group-hover:text-[#2E164E]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-[#2E164E]">Create Opportunity</span>
                    <span class="mt-1 block text-xs text-gray-500">Publish a new placement opportunity</span>
                </span>
                <span class="text-lg text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#E4A024]">→</span>
            </a>

            <a href="{{ route('company.applications.index') }}"
               class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#E4A024] hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 11h8M8 15h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-[#2E164E]">Review Applications</span>
                    <span class="mt-1 block text-xs text-gray-500">Assess and respond to student applications</span>
                </span>
                @if($pendingApplications > 0)
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                        {{ $pendingApplications }}
                    </span>
                @else
                    <span class="text-lg text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#E4A024]">→</span>
                @endif
            </a>

            <a href="{{ route('company.opportunities.index') }}"
               class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-[#E4A024] hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E4A024]/15 text-[#a8720f]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7M9 12h6" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-[#2E164E]">My Opportunities</span>
                    <span class="mt-1 block text-xs text-gray-500">View and manage your listings</span>
                </span>
                <span class="text-lg text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#E4A024]">→</span>
            </a>

        </div>
    </div>

    

</div>
@endsection