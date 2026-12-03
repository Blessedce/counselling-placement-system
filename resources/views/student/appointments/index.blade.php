
@extends('layouts.app')

@section('content')
@php
    $statusClasses = [
        'pending'   => 'bg-amber-50 text-amber-800',
        'approved'  => 'bg-green-50 text-green-700',
        'declined'  => 'bg-red-50 text-red-700',
        'cancelled' => 'bg-gray-100 text-gray-600',
        'completed' => 'bg-sky-50 text-sky-700',
        'no_show'   => 'bg-orange-50 text-orange-700',
    ];

    $label = fn ($value) => ucfirst(str_replace('_', ' ', (string) $value));
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                My Counselling Appointments
            </h1>

            <p class="mt-2 text-sm text-gray-600">
                View your counselling requests, appointment schedules and updates.
            </p>
        </div>

        <a href="{{ route('student.appointments.create') }}"
           class="inline-flex w-fit items-center justify-center gap-2 rounded-lg bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3d2065]">
            <svg class="h-4 w-4 text-[#E4A024]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Request Appointment
        </a>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <span class="font-bold">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Appointment list --}}
    @if($appointments->isEmpty())

        {{-- Empty state --}}
        <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E164E]/5 text-[#2E164E]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18m3 5h-6m3-3v6" />
                </svg>
            </div>

            <h2 class="mt-4 text-lg font-semibold text-gray-900">
                No appointments yet
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Your counselling appointment requests will appear here once submitted.
            </p>

            <a href="{{ route('student.appointments.create') }}"
               class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[#2E164E] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#3d2065]">
                Request an Appointment
                <span class="text-[#E4A024]" aria-hidden="true">→</span>
            </a>
        </div>

    @else

        {{-- Appointment count --}}
        @if(method_exists($appointments, 'total'))
            <div class="mb-5">
                <span class="inline-flex items-center rounded-full bg-[#2E164E]/5 px-4 py-1.5 text-sm font-semibold text-[#2E164E]">
                    {{ $appointments->total() }}
                    {{ \Illuminate\Support\Str::plural('appointment', $appointments->total()) }}
                </span>
            </div>
        @endif

        <div class="space-y-4">

            @foreach($appointments as $appointment)
                @php
                    $badgeClass = $statusClasses[$appointment->status] ?? 'bg-gray-100 text-gray-700';
                @endphp

                <article class="rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:border-[#E4A024]">

                    <div class="flex flex-col gap-5 p-5 sm:p-6">

                        {{-- Appointment information --}}
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2E164E]/5 text-[#2E164E]">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="16" rx="2" />
                                        <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" />
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="text-lg font-bold text-[#2E164E]">
                                        {{ $appointment->scheduled_at->format('d M Y') }}
                                    </h2>

                                    <p class="mt-1 text-sm font-medium text-gray-700">
                                        {{ $appointment->scheduled_at->format('h:i A') }}
                                        <span class="mx-1 text-gray-300">·</span>
                                        {{ $appointment->duration_minutes }} minutes
                                    </p>

                                    <p class="mt-2 text-sm text-gray-600">
                                        Counsellor:
                                        <span class="font-semibold text-gray-800">
                                            {{ $appointment->counsellor?->user?->name ?? 'Not yet assigned' }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            {{-- Status --}}
                            <span class="inline-flex w-fit shrink-0 rounded-full px-3 py-1.5 text-xs font-semibold {{ $badgeClass }}">
                                {{ $label($appointment->status) }}
                            </span>

                        </div>

                        {{-- Appointment metadata --}}
                        <div class="flex flex-wrap gap-x-6 gap-y-3 border-t border-gray-100 pt-4 text-sm text-gray-600">

                            <div class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" d="M12 7v5l3 2" />
                                </svg>

                                {{ $appointment->duration_minutes }} minutes
                            </div>

                            <div class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11.5A7 7 0 0112 2.5a7 7 0 017 7C19 14.8 12 21 12 21zM12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                </svg>

                                {{ $label($appointment->meeting_type) }}
                            </div>

                        </div>

                        {{-- Actions --}}
                        @if($appointment->status === 'declined' || in_array($appointment->status, ['pending', 'approved']))
                            <div class="flex flex-col gap-3 border-t border-gray-100 pt-4 sm:flex-row sm:items-center sm:justify-end">

                                @if($appointment->status === 'declined')
                                    <a href="{{ route('student.appointments.reschedule', $appointment) }}"
                                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#2E164E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3d2065]">
                                        Reschedule / Choose Another Counsellor
                                        <span class="text-[#E4A024]" aria-hidden="true">→</span>
                                    </a>
                                @endif

                                @if(in_array($appointment->status, ['pending', 'approved']))
                                    <form method="POST"
                                          action="{{ route('student.appointments.cancel', $appointment) }}"
                                          onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="w-full rounded-lg border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 sm:w-auto">
                                            Cancel Appointment
                                        </button>
                                    </form>
                                @endif

                            </div>
                        @endif

                    </div>
                </article>
            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $appointments->links() }}
        </div>

    @endif

</div>
@endsection
