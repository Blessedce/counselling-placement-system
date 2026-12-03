 @extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                My Placement Opportunities
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Manage your company's placement listings and track student applications.
            </p>
        </div>

      
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.8 17.5A2 2 0 004.5 20h15a2 2 0 001.7-2.5L13.7 3.9a2 2 0 00-3.4 0z" />
            </svg>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Overview --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Opportunities</p>
            <p class="mt-2 text-3xl font-bold text-[#2E164E]">
                {{ $opportunities->total() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Your company's listings</p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Current Page</p>
            <p class="mt-2 text-3xl font-bold text-[#2E164E]">
                {{ $opportunities->count() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Listings displayed</p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Quick Action</p>
            <a href="{{ route('company.opportunities.create') }}"
               class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] hover:text-[#E4A024]">
                Add a new opportunity
                <span>→</span>
            </a>
            <p class="mt-1 text-xs text-gray-400">Reach more potential applicants</p>
        </div>
    </div>

    {{-- Opportunities table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-1 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#2E164E]">Opportunity Listings</h2>
                <p class="mt-1 text-sm text-gray-500">
                    View and manage all your placement opportunities.
                </p>
            </div>
            <span class="text-xs font-medium text-gray-400">
                {{ $opportunities->total() }} {{ \Illuminate\Support\Str::plural('listing', $opportunities->total()) }}
            </span>
        </div>

        @if($opportunities->count())

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Opportunity
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Employment Type
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Applications
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Deadline
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($opportunities as $opportunity)
                            @php
                                $statusStyles = [
                                    'draft' => 'bg-gray-100 text-gray-700',
                                    'open' => 'bg-green-100 text-green-700',
                                    'closed' => 'bg-red-100 text-red-700',
                                    'filled' => 'bg-blue-100 text-blue-700',
                                ];
                            @endphp

                            <tr class="transition hover:bg-gray-50">

                                {{-- Opportunity --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#2E164E]/10 text-sm font-bold text-[#2E164E]">
                                            {{ strtoupper(substr($opportunity->title, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-gray-900">
                                                {{ $opportunity->title }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $opportunity->location }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Employment type --}}
                                <td class="px-6 py-5">
                                    <span class="inline-flex rounded-lg bg-purple-50 px-3 py-1.5 text-xs font-medium text-[#2E164E]">
                                        {{ ucwords(str_replace('_', ' ', $opportunity->employment_type)) }}
                                    </span>
                                </td>

                                {{-- Applications --}}
                                <td class="px-6 py-5">
                                    <a href="{{ route('company.opportunities.show', $opportunity) }}"
                                       class="inline-flex items-center gap-2 font-semibold text-[#2E164E] hover:text-[#E4A024]">
                                        {{ $opportunity->applications_count }}
                                        <span class="text-xs font-normal text-gray-500">
                                            {{ \Illuminate\Support\Str::plural('application', $opportunity->applications_count) }}
                                        </span>
                                    </a>
                                </td>

                                {{-- Deadline --}}
                                <td class="px-6 py-5 text-sm text-gray-600">
                                    @if($opportunity->application_deadline)
                                        <span class="font-medium">
                                            {{ $opportunity->application_deadline->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">No deadline</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$opportunity->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ ucfirst($opportunity->status) }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-5 text-right">
                                    <a href="{{ route('company.opportunities.show', $opportunity) }}"
                                       class="inline-flex items-center gap-1 text-sm font-semibold text-[#2E164E] hover:text-[#E4A024]">
                                        View Details
                                        <span>→</span>
                                    </a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $opportunities->links() }}
            </div>

        @else

            {{-- Empty state --}}
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#2E164E]/10 text-[#2E164E]">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7M9 12h6" />
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-bold text-[#2E164E]">
                    No placement opportunities yet
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-500">
                    You haven't created any placement opportunities. Start by publishing your first listing to connect with students looking for placements.
                </p>

                <a href="{{ route('company.opportunities.create') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-900">
                    <span class="text-lg leading-none">+</span>
                    Create Your First Opportunity
                </a>
            </div>

        @endif

    </div>

</div>
@endsection