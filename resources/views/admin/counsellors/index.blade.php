@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            Counsellor Management
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            Review counsellor registrations, verify professional details and manage approval status.
        </p>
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

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-semibold text-red-800">Please check the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Counsellor directory --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#2E164E]">
                    Registered Counsellors
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Review and manage counsellor registration requests.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-purple-50 px-3 py-2 text-xs font-semibold text-[#2E164E]">
                {{ $counsellors->total() }} Counsellor(s)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-purple-50/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Counsellor
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Employee Number
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Department
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Specialization
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Status
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($counsellors as $counsellor)
                        @php
                            $counsellorName = $counsellor->user->name ?? 'Unknown Counsellor';
                            $initial = mb_strtoupper(mb_substr(trim($counsellorName), 0, 1));
                        @endphp

                        <tr class="transition hover:bg-purple-50/30">

                            {{-- Counsellor details --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2E164E] text-sm font-bold text-white">
                                        {{ $initial }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $counsellorName }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $counsellor->user->email ?? 'No email available' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Employee number --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">
                                    {{ $counsellor->employee_number ?? 'Not provided' }}
                                </span>
                            </td>

                            {{-- Department --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $counsellor->department ?? 'Not provided' }}
                            </td>

                            {{-- Specialization --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $counsellor->specialization ?? 'Not provided' }}
                            </td>

                            {{-- Approval status --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($counsellor->approval_status === 'approved')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Approved
                                    </span>
                                @elseif($counsellor->approval_status === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Rejected
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Pending
                                    </span>
                                @endif
                            </td>

                            {{-- Approval actions --}}
                            <td class="min-w-48 px-6 py-4">
                                <div class="flex flex-col items-start gap-3">

                                    @if($counsellor->approval_status !== 'approved')
                                        <form method="POST"
                                              action="{{ route('admin.counsellors.update', $counsellor) }}"
                                              onsubmit="return confirm('Are you sure you want to approve this counsellor?')">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="approval_status" value="approved">

                                            <button type="submit"
                                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-green-700">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if($counsellor->approval_status !== 'rejected')
                                        <form method="POST"
                                              action="{{ route('admin.counsellors.update', $counsellor) }}"
                                              class="w-full space-y-2">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="approval_status" value="rejected">

                                            <input type="text"
                                                   name="rejection_reason"
                                                   placeholder="Reason for rejection"
                                                   required
                                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs text-gray-700 placeholder:text-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/10">

                                            <button type="submit"
                                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Reject
                                            </button>
                                        </form>
                                    @endif

                                    @if($counsellor->approval_status === 'approved')
                                        <span class="text-xs text-gray-400">
                                            Approval completed
                                        </span>
                                    @elseif($counsellor->approval_status === 'rejected')
                                        <span class="text-xs text-gray-400">
                                            Registration rejected
                                        </span>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-purple-50 text-[#2E164E]">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm9 0v6m-3-3h6" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-base font-bold text-[#2E164E]">
                                    No Counsellors Found
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    There are currently no counsellor registrations to display.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($counsellors->hasPages())
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $counsellors->links() }}
            </div>
        @endif

    </section>

</div>
@endsection