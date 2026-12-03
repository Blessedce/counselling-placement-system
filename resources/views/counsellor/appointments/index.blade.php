@extends('layouts.app')

@section('content')
@php
    // Colour for each status; anything not listed falls back to grey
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

    $initialsFor = function (?string $name) {
        if (! $name) return '?';
        return collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    };
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            Counselling Appointments
        </h1>
        <p class="mt-2 text-sm text-gray-600">
            View and manage appointments requested by students.
        </p>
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

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        {{-- Card header --}}
        <div class="flex items-center justify-between gap-4 border-b border-gray-200 px-6 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#2E164E]/5 text-[#2E164E]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                    </svg>
                </span>
                <h2 class="font-semibold text-gray-900">Appointment Requests</h2>
            </div>

            @if($appointments->count() && method_exists($appointments, 'total'))
                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                    {{ $appointments->total() }} total
                </span>
            @endif
        </div>

        @if($appointments->count())

            {{-- ============ Desktop / tablet: table ============ --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Date &amp; Time</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Meeting Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($appointments as $appointment)
                            @php
                                $studentName = $appointment->student?->user?->name;
                                $statusClass = $statusStyles[$appointment->status] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
                            @endphp

                            <tr class="hover:bg-gray-50">
                                {{-- Student --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2E164E] text-sm font-bold text-white">
                                            {{ $initialsFor($studentName) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">
                                                {{ $studentName ?? 'Unknown Student' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $appointment->student?->student_number ?? 'No registration number' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Date & time --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $appointment->scheduled_at->format('d M Y') }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $appointment->scheduled_at->format('h:i A') }}
                                    </div>
                                </td>

                                {{-- Meeting type --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                    {{ ucfirst(str_replace('_', ' ', $appointment->meeting_type)) }}
                                </td>

                                {{-- Status --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('counsellor.appointments.show', $appointment) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-[#2E164E] hover:border-[#E4A024] hover:bg-[#E4A024]/5">
                                        View Details
                                        <span aria-hidden="true" class="text-[#E4A024]">→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ============ Mobile: cards ============ --}}
            <ul class="divide-y divide-gray-100 md:hidden">
                @foreach($appointments as $appointment)
                    @php
                        $studentName = $appointment->student?->user?->name;
                        $statusClass = $statusStyles[$appointment->status] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
                    @endphp

                    <li class="px-4 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2E164E] text-sm font-bold text-white">
                                    {{ $initialsFor($studentName) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-gray-900">{{ $studentName ?? 'Unknown Student' }}</p>
                                    <p class="truncate text-sm text-gray-500">
                                        {{ $appointment->student?->student_number ?? 'No registration number' }}
                                    </p>
                                </div>
                            </div>

                            <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </div>

                        <dl class="mt-3 grid grid-cols-2 gap-3 rounded-xl bg-gray-50 p-3 text-sm">
                            <div>
                                <dt class="text-xs text-gray-500">Date &amp; Time</dt>
                                <dd class="font-medium text-gray-900">{{ $appointment->scheduled_at->format('d M Y, h:i A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">Meeting Type</dt>
                                <dd class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $appointment->meeting_type)) }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('counsellor.appointments.show', $appointment) }}"
                           class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-lg bg-[#2E164E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#3d2065]">
                            View Details
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Pagination --}}
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $appointments->links() }}
            </div>

        @else

            {{-- Empty state --}}
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E164E]/5 text-[#2E164E]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No appointments yet</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Student appointment requests will appear here.
                </p>
            </div>

        @endif

    </div>

</div>
@endsection