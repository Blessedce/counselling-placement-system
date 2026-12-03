
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">

    @php
        $isRescheduling = isset($appointment);
    @endphp

    {{-- Back navigation --}}
    <a href="{{ route('student.appointments.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] transition hover:text-[#E4A024]">
        <span aria-hidden="true">←</span>
        Back to My Appointments
    </a>

    {{-- Page heading --}}
    <div class="mb-8 mt-6">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            {{ $isRescheduling ? 'Reschedule Counselling Appointment' : 'Request Counselling Appointment' }}
        </h1>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Choose an approved counsellor and your preferred appointment time.
        </p>
    </div>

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

    @if($counsellors->isEmpty())

        {{-- No counsellors available --}}
        <div class="rounded-2xl border border-amber-200 bg-white p-8 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E4A024]/15 text-[#8a5c0a]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.3 3.9 2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3l-7.5-13.1a2 2 0 00-3.4 0z" />
                </svg>
            </div>

            <h2 class="mt-4 text-lg font-bold text-[#2E164E]">
                No Counsellors Available
            </h2>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-600">
                There are currently no approved counsellors available for appointment requests. Please check again later.
            </p>

            <a href="{{ route('student.appointments.index') }}"
               class="mt-6 inline-flex items-center rounded-lg bg-[#2E164E] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#3d2065]">
                Back to My Appointments
            </a>
        </div>

    @else

        {{-- Appointment form --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 bg-[#2E164E]/[0.03] px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2E164E] text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-[#2E164E]">
                            Appointment Information
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Complete the details below to submit your request.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">

                <form method="POST"
                      action="{{ $isRescheduling
                          ? route('student.appointments.reschedule.store', $appointment)
                          : route('student.appointments.store') }}">

                    @csrf

                    {{-- Counsellor selection --}}
                    <div class="mb-7">
                        <label for="counsellor_profile_id"
                               class="mb-2 block text-sm font-semibold text-gray-700">
                            Choose a Counsellor
                            <span class="text-red-500">*</span>
                        </label>

                        <p class="mb-3 text-xs leading-5 text-gray-500">
                            Select an approved counsellor based on your preferred area of support.
                        </p>

                        <select name="counsellor_profile_id"
                                id="counsellor_profile_id"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-[#2E164E] focus:outline-none focus:ring-2 focus:ring-[#2E164E]/15">

                            <option value="">Select a counsellor</option>

                            @foreach($counsellors as $counsellor)
                                <option value="{{ $counsellor->id }}"
                                    {{ old('counsellor_profile_id', $appointment->counsellor_profile_id ?? '') == $counsellor->id ? 'selected' : '' }}>
                                    {{ $counsellor->user->name }}
                                    @if($counsellor->specialization)
                                        — {{ $counsellor->specialization }}
                                    @endif
                                </option>
                            @endforeach

                        </select>

                        @error('counsellor_profile_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date and time --}}
                    <div class="mb-7">
                        <label for="scheduled_at"
                               class="mb-2 block text-sm font-semibold text-gray-700">
                            Preferred Date and Time
                            <span class="text-red-500">*</span>
                        </label>

                        <p class="mb-3 text-xs leading-5 text-gray-500">
                            Select a future date and the time that works best for you.
                        </p>

                        <input type="datetime-local"
                               name="scheduled_at"
                               id="scheduled_at"
                               value="{{ old('scheduled_at', $isRescheduling ? $appointment->scheduled_at->format('Y-m-d\TH:i') : '') }}"
                               min="{{ now()->format('Y-m-d\TH:i') }}"
                               required
                               class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-[#2E164E] focus:outline-none focus:ring-2 focus:ring-[#2E164E]/15">

                        @error('scheduled_at')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting type --}}
                    <div class="mb-7">
                        <label for="meeting_type"
                               class="mb-2 block text-sm font-semibold text-gray-700">
                            Meeting Type
                            <span class="text-red-500">*</span>
                        </label>

                        <select name="meeting_type"
                                id="meeting_type"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-[#2E164E] focus:outline-none focus:ring-2 focus:ring-[#2E164E]/15">

                            <option value="">Select meeting type</option>

                            <option value="in_person" {{ old('meeting_type', $appointment->meeting_type ?? '') === 'in_person' ? 'selected' : '' }}>
                                In Person
                            </option>

                            <option value="online" {{ old('meeting_type', $appointment->meeting_type ?? '') === 'online' ? 'selected' : '' }}>
                                Online
                            </option>

                        </select>

                        @error('meeting_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Reason --}}
                    <div class="mb-8">
                        <label for="student_message"
                               class="mb-2 block text-sm font-semibold text-gray-700">
                            Reason for Appointment
                        </label>

                        <p class="mb-3 text-xs leading-5 text-gray-500">
                            Briefly describe what you would like assistance with. This helps the counsellor prepare for your session.
                        </p>

                        <textarea name="student_message"
                                  id="student_message"
                                  rows="5"
                                  maxlength="5000"
                                  placeholder="Briefly describe what you would like help with..."
                                  class="w-full resize-y rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 shadow-sm placeholder:text-gray-400 focus:border-[#2E164E] focus:outline-none focus:ring-2 focus:ring-[#2E164E]/15">{{ old('student_message', $appointment->student_message ?? '') }}</textarea>

                        @error('student_message')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Form actions --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('student.appointments.index') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Cancel
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#2E164E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3d2065] focus:outline-none focus:ring-2 focus:ring-[#2E164E] focus:ring-offset-2">

                            {{ $isRescheduling ? 'Submit Rescheduled Request' : 'Submit Appointment Request' }}

                            <span class="text-[#E4A024]" aria-hidden="true">→</span>
                        </button>

                    </div>

                </form>

            </div>
        </section>

        {{-- Privacy note --}}
        <div class="mt-5 flex items-start gap-3 rounded-xl border border-[#E4A024]/25 bg-[#E4A024]/[0.05] p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#8a5c0a]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-9h.01M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>

            <p class="text-xs leading-5 text-gray-600">
                Your appointment information is intended for counselling purposes and will be handled through the university's counselling system.
            </p>
        </div>

    @endif

</div>
@endsection
