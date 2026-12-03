@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    @php
        $studentName = $student->user->name ?? 'Unknown Student';
        $initial = mb_strtoupper(mb_substr(trim($studentName), 0, 1));

        $applicationStatusStyles = [
            'submitted' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'under_review' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'shortlisted' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
            'interview' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'offered' => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            'accepted' => 'bg-green-50 text-green-700 ring-green-600/20',
            'rejected' => 'bg-red-50 text-red-700 ring-red-600/20',
            'withdrawn' => 'bg-gray-100 text-gray-600 ring-gray-500/20',
        ];

        $appointmentStatusStyles = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'approved' => 'bg-green-50 text-green-700 ring-green-600/20',
            'declined' => 'bg-red-50 text-red-700 ring-red-600/20',
            'cancelled' => 'bg-gray-100 text-gray-600 ring-gray-500/20',
            'completed' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'no_show' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
        ];
    @endphp

    {{-- Page heading --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('admin.students.index') }}"
               class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] transition hover:text-[#E4A024]">
                <span>←</span>
                Back to Students
            </a>

            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                Student Profile
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                View student academic records and system activity.
            </p>
        </div>

        <div>
            @if($student->user->is_active)
                <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 ring-1 ring-inset ring-green-600/20">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Active Account
                </span>
            @else
                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                    Inactive Account
                </span>
            @endif
        </div>
    </div>

    {{-- Student profile banner --}}
    <section class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="h-2 bg-[#2E164E]"></div>

        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-[#2E164E] text-3xl font-bold text-white shadow-sm">
                {{ $initial }}
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-bold text-[#2E164E] sm:text-2xl">
                    {{ $studentName }}
                </h2>
                <p class="mt-1 break-all text-sm text-gray-500">
                    {{ $student->user->email ?? 'No email available' }}
                </p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="rounded-lg bg-purple-50 px-3 py-1.5 text-xs font-semibold text-[#2E164E]">
                        {{ $student->student_number }}
                    </span>

                    @if($student->programme)
                        <span class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                            {{ $student->programme }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Personal information --}}
    <section class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
            <h2 class="font-bold text-[#2E164E]">Personal Information</h2>
            <p class="mt-1 text-xs text-gray-500">Student contact and identification details.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Full Name</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $studentName }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Email Address</p>
                <p class="mt-2 break-all text-sm font-semibold text-gray-800">
                    {{ $student->user->email ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Registration Number</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->student_number }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Phone</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->phone ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Gender</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->gender ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Account Status</p>
                <p class="mt-2 text-sm font-semibold {{ $student->user->is_active ? 'text-green-700' : 'text-red-700' }}">
                    {{ $student->user->is_active ? 'Active' : 'Inactive' }}
                </p>
            </div>

        </div>
    </section>

    {{-- Academic information --}}
    <section class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
            <h2 class="font-bold text-[#2E164E]">Academic Information</h2>
            <p class="mt-1 text-xs text-gray-500">Student programme and education details.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Education Status</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->education_status ? ucfirst(str_replace('_', ' ', $student->education_status)) : 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Faculty</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->faculty ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Programme</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->programme ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Year of Study</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->year_of_study ?? 'Not applicable' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Graduation Year</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $student->graduation_year ?? 'Not provided' }}
                </p>
            </div>

        </div>
    </section>

    {{-- Placement applications --}}
    <section class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-gray-100 bg-gray-50/70 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-[#2E164E]">Placement Applications</h2>
                <p class="mt-1 text-xs text-gray-500">Opportunities this student has applied for.</p>
            </div>

            <span class="w-fit rounded-lg bg-purple-50 px-3 py-1.5 text-xs font-semibold text-[#2E164E]">
                {{ $student->placementApplications->count() }} Application(s)
            </span>
        </div>

        <div class="p-6">
            @forelse($student->placementApplications as $application)
                @php
                    $applicationStatusClass = $applicationStatusStyles[$application->status] ?? 'bg-gray-100 text-gray-600 ring-gray-500/20';
                @endphp

                <div class="flex flex-col gap-4 border-b border-gray-100 py-5 first:pt-0 last:border-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800">
                            {{ $application->opportunity->title ?? 'Opportunity unavailable' }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $application->opportunity->company->company_name ?? 'Company unavailable' }}
                        </p>
                        <p class="mt-2 text-xs text-gray-400">
                            Applied {{ $application->created_at->format('d M Y') }}
                        </p>
                    </div>

                    <div class="shrink-0">
                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $applicationStatusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-purple-50 text-[#2E164E]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h8" />
                        </svg>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-gray-700">No Placement Applications</p>
                    <p class="mt-1 text-sm text-gray-500">This student has not submitted any placement applications.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Counselling appointments --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-gray-100 bg-gray-50/70 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-[#2E164E]">Counselling Appointments</h2>
                <p class="mt-1 text-xs text-gray-500">Student counselling appointment history.</p>
            </div>

            <span class="w-fit rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                {{ $student->appointments->count() }} Appointment(s)
            </span>
        </div>

        <div class="p-6">
            @forelse($student->appointments as $appointment)
                @php
                    $appointmentStatusClass = $appointmentStatusStyles[$appointment->status] ?? 'bg-gray-100 text-gray-600 ring-gray-500/20';
                @endphp

                <div class="flex flex-col gap-4 border-b border-gray-100 py-5 first:pt-0 last:border-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800">
                            {{ $appointment->counsellor->user->name ?? 'Counsellor unavailable' }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $appointment->scheduled_at->format('d M Y, h:i A') }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">
                            {{ ucfirst(str_replace('_', ' ', $appointment->meeting_type)) }}
                            · {{ $appointment->duration_minutes }} minutes
                        </p>
                    </div>

                    <div class="shrink-0">
                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $appointmentStatusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-amber-50 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="17" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-gray-700">No Counselling Appointments</p>
                    <p class="mt-1 text-sm text-gray-500">This student has no counselling appointment records.</p>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection