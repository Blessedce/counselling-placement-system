@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            Audit Logs
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            Monitor administrative activities and track changes made throughout the system.
        </p>
    </div>

    {{-- Search and filter --}}
    <section class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-5">
            <h2 class="text-base font-bold text-[#2E164E]">
                Activity Search
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Find specific activities using an administrator name, description or action type.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.audit-logs.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-12">

            <div class="md:col-span-5">
                <label for="search" class="mb-2 block text-sm font-semibold text-gray-700">
                    Search audit logs
                </label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Search administrator or description..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-700 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10"
                >
            </div>

            <div class="md:col-span-4">
                <label for="action" class="mb-2 block text-sm font-semibold text-gray-700">
                    Filter by action
                </label>
                <select
                    name="action"
                    id="action"
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-700 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10"
                >
                    <option value="">All actions</option>

                    <option value="student_activated" @selected($action === 'student_activated')>
                        Student Activated
                    </option>
                    <option value="student_deactivated" @selected($action === 'student_deactivated')>
                        Student Deactivated
                    </option>
                    <option value="company_approved" @selected($action === 'company_approved')>
                        Company Approved
                    </option>
                    <option value="company_rejected" @selected($action === 'company_rejected')>
                        Company Rejected
                    </option>
                    <option value="counsellor_approved" @selected($action === 'counsellor_approved')>
                        Counsellor Approved
                    </option>
                    <option value="counsellor_rejected" @selected($action === 'counsellor_rejected')>
                        Counsellor Rejected
                    </option>

                    <option value="appointment_requested" @selected($action === 'appointment_requested')>
                        Appointment Requested
                    </option>
                    <option value="appointment_cancelled" @selected($action === 'appointment_cancelled')>
                        Appointment Cancelled
                    </option>
                    <option value="appointment_rescheduled" @selected($action === 'appointment_rescheduled')>
                        Appointment Rescheduled
                    </option>
                    <option value="appointment_approved" @selected($action === 'appointment_approved')>
                        Appointment Approved
                    </option>
                    <option value="appointment_declined" @selected($action === 'appointment_declined')>
                        Appointment Declined
                    </option>
                    <option value="appointment_completed" @selected($action === 'appointment_completed')>
                        Appointment Completed
                    </option>
                    <option value="appointment_no_show" @selected($action === 'appointment_no_show')>
                        Appointment No-Show
                    </option>

                    <option value="placement_opportunity_created" @selected($action === 'placement_opportunity_created')>
                        Placement Opportunity Created
                    </option>
                    <option value="placement_opportunity_updated" @selected($action === 'placement_opportunity_updated')>
                        Placement Opportunity Updated
                    </option>
                    <option value="placement_opportunity_status_changed" @selected($action === 'placement_opportunity_status_changed')>
                        Placement Opportunity Status Changed
                    </option>
                    <option value="placement_opportunity_deleted" @selected($action === 'placement_opportunity_deleted')>
                        Placement Opportunity Deleted
                    </option>

                    <option value="placement_application_submitted" @selected($action === 'placement_application_submitted')>
                        Placement Application Submitted
                    </option>
                    <option value="placement_application_withdrawn" @selected($action === 'placement_application_withdrawn')>
                        Placement Application Withdrawn
                    </option>
                    <option value="placement_application_reviewed" @selected($action === 'placement_application_reviewed')>
                        Placement Application Reviewed
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2 md:col-span-3">
                <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#2E164E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-900">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-4-4" />
                    </svg>
                    Filter
                </button>

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="inline-flex flex-1 items-center justify-center rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- Activity history --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#2E164E]">
                    Activity History
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    A chronological record of system activities.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-purple-50 px-3 py-2 text-xs font-semibold text-[#2E164E]">
                {{ $auditLogs->total() }} Recorded Activities
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-purple-50/70">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Date & Time
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Administrator
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Action
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Description
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            IP Address
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">
                            Details
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($auditLogs as $log)
                        <tr class="transition hover:bg-purple-50/30">

                            {{-- Date and time --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $log->created_at->format('d M Y') }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $log->created_at->format('h:i A') }}
                                </p>
                            </td>

                            {{-- Administrator --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-purple-100 text-xs font-bold text-[#2E164E]">
                                        {{ mb_strtoupper(mb_substr($log->user?->name ?? 'D', 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-800">
                                        {{ $log->user?->name ?? 'Deleted User' }}
                                    </span>
                                </div>
                            </td>

                            {{-- Action --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full bg-purple-50 px-3 py-1.5 text-xs font-semibold text-[#2E164E] ring-1 ring-inset ring-purple-200">
                                    {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                </span>
                            </td>

                            {{-- Description --}}
                            <td class="max-w-sm px-5 py-4 text-sm leading-6 text-gray-600">
                                {{ $log->description ?? 'No description available' }}
                            </td>

                            {{-- IP address --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-lg bg-gray-100 px-2.5 py-1.5 font-mono text-xs text-gray-600">
                                    {{ $log->ip_address ?? 'Not recorded' }}
                                </span>
                            </td>

                            {{-- Details --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <a href="{{ route('admin.audit-logs.show', $log) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-purple-200 px-3 py-2 text-xs font-semibold text-[#2E164E] transition hover:border-[#2E164E] hover:bg-purple-50">
                                    View Details
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
                                    </svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-purple-50 text-[#2E164E]">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-base font-bold text-[#2E164E]">
                                    No Audit Activities Found
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    No activities match your search or filter criteria.
                                </p>
                                @if($search || $action)
                                    <a href="{{ route('admin.audit-logs.index') }}"
                                       class="mt-4 inline-block text-sm font-semibold text-[#2E164E] underline underline-offset-4 hover:text-purple-700">
                                        Clear filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($auditLogs->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $auditLogs->links() }}
            </div>
        @endif

    </section>

</div>
@endsection