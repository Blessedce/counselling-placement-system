@extends('layouts.app')

@section('content')
@php
    // Same status colours as the appointments list
    $statusStyles = [
        'pending'     => 'bg-amber-50 text-amber-700 ring-amber-200',
        'requested'   => 'bg-amber-50 text-amber-700 ring-amber-200',
        'approved'    => 'bg-green-50 text-green-700 ring-green-200',
        'confirmed'   => 'bg-green-50 text-green-700 ring-green-200',
        'accepted'    => 'bg-green-50 text-green-700 ring-green-200',
        'scheduled'   => 'bg-blue-50 text-blue-700 ring-blue-200',
        'rescheduled' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'completed'   => 'bg-[#2E164E]/5 text-[#2E164E] ring-[#2E164E]/20',
        'cancelled'   => 'bg-red-50 text-red-700 ring-red-200',
        'canceled'    => 'bg-red-50 text-red-700 ring-red-200',
        'rejected'    => 'bg-red-50 text-red-700 ring-red-200',
        'declined'    => 'bg-red-50 text-red-700 ring-red-200',
        'no_show'     => 'bg-gray-100 text-gray-600 ring-gray-200',
    ];
    $statusClass = $statusStyles[$appointment->status] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
    $statusLabel = ucfirst(str_replace('_', ' ', $appointment->status));

    $studentName = $appointment->student?->user?->name;
    $initials = $studentName
        ? collect(preg_split('/\s+/', trim($studentName)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('')
        : '?';

    $inputClass = 'block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm focus:border-[#E4A024] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/20';
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Back link --}}
    <a href="{{ route('counsellor.appointments.index') }}"
       class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-[#2E164E] hover:text-[#E4A024]">
        <span aria-hidden="true">&larr;</span> Back to Appointments
    </a>

    {{-- Page heading --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">Appointment Details</h1>
            <p class="mt-2 text-sm text-gray-600">
                Review the student's counselling appointment request.
            </p>
        </div>

        <span class="inline-flex w-fit items-center rounded-full px-4 py-1.5 text-sm font-semibold ring-1 ring-inset {{ $statusClass }}">
            {{ $statusLabel }}
        </span>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- ============ LEFT: details ============ --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Student Information --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#2E164E] text-base font-bold text-white">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Student Information</p>
                        <h2 class="truncate text-lg font-semibold text-gray-900">{{ $studentName ?? 'Not available' }}</h2>
                    </div>
                </div>

                <dl class="grid grid-cols-1 gap-x-6 gap-y-5 px-6 py-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->student?->user?->name ?? 'Not available' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Registration Number</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->student?->student_number ?? 'Not available' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Email Address</dt>
                        <dd class="mt-1 break-all text-sm font-medium text-gray-900">{{ $appointment->student?->user?->email ?? 'Not available' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone Number</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->student?->phone ?? 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Programme</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->student?->programme ?? 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Faculty</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->student?->faculty ?? 'Not provided' }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Appointment Information --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-lg font-semibold text-gray-900">Appointment Information</h2>
                </div>

                <dl class="grid grid-cols-1 gap-x-6 gap-y-5 px-6 py-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Date</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->scheduled_at->format('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Time</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->scheduled_at->format('h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Duration</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->duration_minutes }} minutes</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Meeting Type</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $appointment->meeting_type)) }}</dd>
                    </div>

                    @if($appointment->meeting_type === 'online')
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Meeting Platform</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->meeting_platform ?? 'Not specified' }}</dd>
                        </div>
                    @endif

                    @if($appointment->location)
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Location</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $appointment->location }}</dd>
                        </div>
                    @endif

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </dd>
                    </div>
                </dl>

                {{-- Student's message --}}
                <div class="border-t border-gray-100 px-6 py-5">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Student's Message</p>
                    <div class="mt-2 rounded-xl border-l-4 border-[#E4A024] bg-gray-50 px-4 py-3">
                        <p class="whitespace-pre-line text-sm text-gray-800">{{ $appointment->student_message ?: 'No message provided.' }}</p>
                    </div>
                </div>
            </section>
        </div>

        {{-- ============ RIGHT: schedule summary + actions ============ --}}
        <aside class="space-y-6">

            {{-- Schedule summary --}}
            <div class="rounded-2xl bg-[#2E164E] p-6 text-white shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-white/50">Scheduled for</p>
                <div class="mt-3 flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-white text-[#2E164E]">
                        <span class="text-[11px] font-semibold uppercase text-[#E4A024]">{{ $appointment->scheduled_at->format('M') }}</span>
                        <span class="text-2xl font-bold leading-none">{{ $appointment->scheduled_at->format('d') }}</span>
                    </div>
                    <div>
                        <p class="font-semibold">{{ $appointment->scheduled_at->format('l') }}</p>
                        <p class="text-sm text-white/70">{{ $appointment->scheduled_at->format('h:i A') }} &middot; {{ $appointment->duration_minutes }} min</p>
                        <p class="text-sm text-white/70">{{ ucfirst(str_replace('_', ' ', $appointment->meeting_type)) }}</p>
                    </div>
                </div>
            </div>

            {{-- Respond to appointment (pending only) --}}
            @if($appointment->status === 'pending')
                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900">Respond to Appointment</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Approve or decline this student's appointment request.
                    </p>

                    <form method="POST"
                          action="{{ route('counsellor.appointments.respond', $appointment) }}"
                          class="mt-5">
                        @csrf
                        @method('PATCH')

                        <div class="mb-5">
                            <label for="response_message" class="mb-1.5 block text-sm font-medium text-gray-700">
                                Response Message
                            </label>
                            <textarea
                                id="response_message"
                                name="response_message"
                                rows="4"
                                maxlength="5000"
                                class="{{ $inputClass }}"
                                placeholder="Enter a message to the student. A reason is required when declining."
                            >{{ old('response_message') }}</textarea>

                            @error('response_message')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        @error('decision')
                            <p class="mb-3 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="flex flex-col gap-3">
                            <button
                                type="submit"
                                name="decision"
                                value="approved"
                                class="w-full rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-200"
                            >
                                Approve Appointment
                            </button>

                            <button
                                type="submit"
                                name="decision"
                                value="declined"
                                class="w-full rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-600 hover:bg-red-50 focus:outline-none focus:ring-4 focus:ring-red-100"
                            >
                                Decline Appointment
                            </button>
                        </div>
                    </form>
                </section>
            @endif

            {{-- Record outcome (approved only) --}}
            @if($appointment->status === 'approved')
                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900">Record Appointment Outcome</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        After the scheduled meeting, record whether the student attended.
                    </p>

                    <form method="POST"
                          action="{{ route('counsellor.appointments.outcome', $appointment) }}"
                          class="mt-5">
                        @csrf
                        @method('PATCH')

                        <div class="mb-5">
                            <label for="counsellor_notes" class="mb-1.5 block text-sm font-medium text-gray-700">
                                Counselling Notes
                            </label>
                            <textarea
                                id="counsellor_notes"
                                name="counsellor_notes"
                                rows="4"
                                maxlength="5000"
                                class="{{ $inputClass }}"
                                placeholder="Enter any relevant notes about the session..."
                            >{{ old('counsellor_notes', $appointment->counsellor_notes) }}</textarea>

                            @error('counsellor_notes')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        @error('outcome')
                            <p class="mb-3 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="flex flex-col gap-3">
                            <button
                                type="submit"
                                name="outcome"
                                value="completed"
                                class="w-full rounded-xl bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#3d2065] focus:outline-none focus:ring-4 focus:ring-[#E4A024]/40"
                            >
                                Mark as Completed
                            </button>

                            <button
                                type="submit"
                                name="outcome"
                                value="no_show"
                                class="w-full rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-600 hover:bg-red-50 focus:outline-none focus:ring-4 focus:ring-red-100"
                            >
                                Mark as No-Show
                            </button>
                        </div>
                    </form>
                </section>
            @endif

        </aside>
    </div>

</div>
@endsection