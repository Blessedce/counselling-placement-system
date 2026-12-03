@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                    Placement Applications
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Review and manage applications submitted by students for your opportunities.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white px-5 py-3 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Total Applications</p>
                <p class="mt-1 text-2xl font-bold text-[#2E164E] tabular-nums">
                    {{ $applications->total() }}
                </p>
            </div>
        </div>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Applications --}}
    @if($applications->isEmpty())

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-50 text-[#2E164E]">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-bold text-[#2E164E]">
                    No Applications Yet
                </h3>

                <p class="mt-2 max-w-md text-sm leading-6 text-gray-500">
                    Student applications submitted for your placement opportunities will appear here. Once students start applying, you can review their details and application progress.
                </p>

                <a href="{{ route('company.opportunities.index') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-900">
                    View My Opportunities
                    <span>→</span>
                </a>
            </div>
        </div>

    @else

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            {{-- Table heading --}}
            <div class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-bold text-[#2E164E]">Received Applications</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Review each application to view the student's profile and submitted documents.
                    </p>
                </div>
                <span class="text-xs font-medium text-gray-500">
                    Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }} of {{ $applications->total() }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Student
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Opportunity
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Programme
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Applied On
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($applications as $application)
                            @php
                                $studentName = $application->student->user->name ?? 'N/A';
                                $studentInitial = $studentName !== 'N/A'
                                    ? mb_strtoupper(mb_substr(trim($studentName), 0, 1))
                                    : '?';

                                $statusStyles = [
                                    'submitted' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                    'under_review' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                    'shortlisted' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                                    'interview' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
                                    'offered' => 'bg-teal-50 text-teal-700 ring-teal-600/20',
                                    'accepted' => 'bg-green-50 text-green-700 ring-green-600/20',
                                    'rejected' => 'bg-red-50 text-red-700 ring-red-600/20',
                                    'withdrawn' => 'bg-gray-100 text-gray-600 ring-gray-500/20',
                                ];

                                $statusClass = $statusStyles[$application->status] ?? 'bg-gray-100 text-gray-600 ring-gray-500/20';
                            @endphp

                            <tr class="transition hover:bg-purple-50/30">

                                {{-- Student --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#2E164E] text-sm font-bold text-white">
                                            {{ $studentInitial }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">
                                                {{ $studentName }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                {{ $application->student->user->email ?? 'No email available' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Opportunity --}}
                                <td class="px-6 py-4">
                                    <p class="max-w-xs text-sm font-semibold text-gray-800">
                                        {{ $application->opportunity->title ?? 'Opportunity unavailable' }}
                                    </p>
                                </td>

                                {{-- Programme --}}
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        {{ $application->student->programme ?? 'N/A' }}
                                    </span>
                                </td>

                                {{-- Application date --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        {{ $application->created_at->format('d M Y') }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('company.applications.show', $application) }}"
                                       class="inline-flex items-center gap-2 rounded-lg border border-[#2E164E]/20 px-4 py-2 text-xs font-semibold text-[#2E164E] transition hover:border-[#2E164E] hover:bg-[#2E164E] hover:text-white">
                                        Review
                                        <span>→</span>
                                    </a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($applications->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $applications->links() }}
                </div>
            @endif

        </div>

    @endif

</div>
@endsection