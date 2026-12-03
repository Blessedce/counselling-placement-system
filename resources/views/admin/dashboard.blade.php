@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            Administrator Dashboard
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            Monitor system activity, manage users and oversee counselling and placement operations.
        </p>
    </div>

    {{-- Welcome banner --}}
    <div class="relative mb-8 overflow-hidden rounded-2xl bg-[#2E164E] p-6 shadow-sm sm:p-8">
        <div class="relative z-10">
            <p class="text-sm font-medium text-purple-200">
                System Administration
            </p>
            <h2 class="mt-2 text-2xl font-bold text-white">
                Welcome to the Admin Dashboard
            </h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-purple-100">
                Manage registered students, companies and counsellors while keeping track of placement opportunities, applications and appointment activity.
            </p>
        </div>

        <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full border-[20px] border-[#E4A024]/20"></div>
    </div>

    {{-- Statistics --}}
    <div class="mb-8">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#2E164E]">System Overview</h2>
                <p class="mt-1 text-sm text-gray-500">Key registration and activity statistics.</p>
            </div>
        </div>

        @php
            $statistics = [
                [
                    'label' => 'Total Students',
                    'value' => $totalStudents,
                    'description' => 'Registered student accounts',
                    'icon' => 'users',
                    'color' => 'bg-purple-100 text-[#2E164E]',
                ],
                [
                    'label' => 'Registered Companies',
                    'value' => $totalCompanies,
                    'description' => 'Company accounts',
                    'icon' => 'building',
                    'color' => 'bg-amber-100 text-amber-700',
                ],
                [
                    'label' => 'Registered Counsellors',
                    'value' => $totalCounsellors,
                    'description' => 'Counsellor accounts',
                    'icon' => 'user-check',
                    'color' => 'bg-blue-100 text-blue-700',
                ],
                [
                    'label' => 'Placement Opportunities',
                    'value' => $totalOpportunities,
                    'description' => 'Opportunities created',
                    'icon' => 'briefcase',
                    'color' => 'bg-indigo-100 text-indigo-700',
                ],
                [
                    'label' => 'Placement Applications',
                    'value' => $totalApplications,
                    'description' => 'Applications submitted',
                    'icon' => 'file-text',
                    'color' => 'bg-teal-100 text-teal-700',
                ],
                [
                    'label' => 'Pending Appointments',
                    'value' => $pendingAppointments,
                    'description' => 'Awaiting counsellor response',
                    'icon' => 'calendar-clock',
                    'color' => 'bg-orange-100 text-orange-700',
                ],
                [
                    'label' => 'Pending Counsellor Approvals',
                    'value' => $pendingCounsellors,
                    'description' => 'Awaiting administrator review',
                    'icon' => 'user-round-check',
                    'color' => 'bg-rose-100 text-rose-700',
                ],
                [
                    'label' => 'Pending Company Approvals',
                    'value' => $pendingCompanies,
                    'description' => 'Awaiting administrator review',
                    'icon' => 'building-2',
                    'color' => 'bg-yellow-100 text-yellow-700',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($statistics as $statistic)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium leading-5 text-gray-500">
                                {{ $statistic['label'] }}
                            </p>
                            <p class="mt-3 text-3xl font-bold tabular-nums text-[#2E164E]">
                                {{ $statistic['value'] }}
                            </p>
                        </div>

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $statistic['color'] }}">
                            @if($statistic['icon'] === 'users')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m18 0v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8zm9-3a4 4 0 00-3-3.87" />
                                </svg>
                            @elseif($statistic['icon'] === 'building' || $statistic['icon'] === 'building-2')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2" />
                                </svg>
                            @elseif($statistic['icon'] === 'user-check' || $statistic['icon'] === 'user-round-check')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm8-1l2 2 4-4" />
                                </svg>
                            @elseif($statistic['icon'] === 'briefcase')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="3" y="7" width="18" height="14" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 12h18m-11 0v2h4v-2" />
                                </svg>
                            @elseif($statistic['icon'] === 'file-text')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h8" />
                                </svg>
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="17" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18M12 14v3m0 0l-2-2m2 2l2-2" />
                                </svg>
                            @endif
                        </div>
                    </div>

                    <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-400">
                        {{ $statistic['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Management shortcuts --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-[#2E164E]">Management Shortcuts</h2>
            <p class="mt-1 text-sm text-gray-500">
                Quickly access important system administration areas.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">

            <a href="{{ route('admin.counsellors.index') }}"
               class="group flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-5 transition hover:border-[#2E164E]/30 hover:bg-purple-50/50">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-[#2E164E]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm8-1l2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 group-hover:text-[#2E164E]">
                            Manage Counsellors
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Review and manage counsellor registrations.
                        </p>
                    </div>
                </div>
                <span class="text-xl text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#2E164E]">→</span>
            </a>

            <a href="{{ route('admin.companies.index') }}"
               class="group flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-5 transition hover:border-[#E4A024]/50 hover:bg-amber-50/50">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 group-hover:text-[#2E164E]">
                            Manage Companies
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Review and manage company registrations.
                        </p>
                    </div>
                </div>
                <span class="text-xl text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#E4A024]">→</span>
            </a>

        </div>
    </section>

 

</div>
@endsection