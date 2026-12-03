
@extends('layouts.app')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    $firstName = explode(' ', trim(auth()->user()->name))[0];

    $percent = fn ($value) => $totalAppointments > 0
        ? round(($value / $totalAppointments) * 100)
        : 0;

    $stats = [
        [
            'label' => 'Total Appointments',
            'value' => $totalAppointments,
            'note'  => 'All requests received',
            'icon'  => 'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
            'tile'  => 'bg-[#2E164E] text-white',
        ],
        [
            'label' => 'Pending Requests',
            'value' => $pendingAppointments,
            'note'  => $percent($pendingAppointments) . '% awaiting your response',
            'icon'  => 'M12 7v5l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'tile'  => 'bg-amber-100 text-amber-700',
        ],
        [
            'label' => 'Approved Appointments',
            'value' => $approvedAppointments,
            'note'  => $percent($approvedAppointments) . '% of all requests',
            'icon'  => 'M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'tile'  => 'bg-green-100 text-green-700',
        ],
        [
            'label' => 'Completed Appointments',
            'value' => $completedAppointments,
            'note'  => $percent($completedAppointments) . '% of all requests',
            'icon'  => 'M12 14l9-5-9-5-9 5 9 5zM5 11.5V16c0 1.5 3.1 3 7 3s7-1.5 7-3v-4.5',
            'tile'  => 'bg-[#E4A024]/15 text-[#a8720f]',
        ],
    ];
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Welcome banner --}}
    <div class="relative overflow-hidden rounded-2xl bg-[#2E164E] px-6 py-8 text-white sm:px-8">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#E4A024]/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-48 w-48 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

                <h1 class="text-2xl font-bold sm:text-3xl">
                    {{ $greeting }}, {{ $firstName }}
                </h1>

                <p class="mt-2 max-w-xl text-sm text-white/70">
                    Here's an overview of your counselling appointments.

                    @if($pendingAppointments > 0)
                        You have
                        <span class="font-semibold text-[#E4A024]">
                            {{ $pendingAppointments }}
                            pending {{ \Illuminate\Support\Str::plural('request', $pendingAppointments) }}
                        </span>
                        waiting for you.
                    @else
                        You're all caught up.
                    @endif
                </p>
            </div>

            <a href="{{ route('counsellor.appointments.index') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#E4A024] px-5 py-3 text-sm font-semibold text-[#2E164E] hover:bg-[#f0b13a]">
                View Appointments
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($stats as $stat)
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <p class="text-sm font-medium text-gray-500">
                        {{ $stat['label'] }}
                    </p>

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $stat['tile'] }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                        </svg>
                    </span>
                </div>

                <p class="mt-2 text-3xl font-bold text-[#2E164E]">
                    {{ $stat['value'] }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    {{ $stat['note'] }}
                </p>
            </div>
        @endforeach
    </div>

    

    {{-- Appointment breakdown and quick actions --}}
    <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">

        {{-- Appointment breakdown --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-lg font-semibold text-gray-900">
                Appointment Breakdown
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                How your appointments are spread across each stage.
            </p>

            @if($totalAppointments > 0)

                <div class="mt-6 flex h-3 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full bg-amber-400"
                         style="width: {{ $percent($pendingAppointments) }}%"></div>

                    <div class="h-full bg-green-500"
                         style="width: {{ $percent($approvedAppointments) }}%"></div>

                    <div class="h-full bg-[#2E164E]"
                         style="width: {{ $percent($completedAppointments) }}%"></div>
                </div>

                <dl class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="flex items-center justify-between rounded-xl bg-gray-50 px-4 py-3">
                        <dt class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            Pending
                        </dt>
                        <dd class="text-sm font-semibold text-gray-900">
                            {{ $percent($pendingAppointments) }}%
                        </dd>
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-gray-50 px-4 py-3">
                        <dt class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                            Approved
                        </dt>
                        <dd class="text-sm font-semibold text-gray-900">
                            {{ $percent($approvedAppointments) }}%
                        </dd>
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-gray-50 px-4 py-3">
                        <dt class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#2E164E]"></span>
                            Completed
                        </dt>
                        <dd class="text-sm font-semibold text-gray-900">
                            {{ $percent($completedAppointments) }}%
                        </dd>
                    </div>
                </dl>

                <p class="mt-4 text-xs text-gray-400">
                    Any remaining share is appointments in other states, such as cancelled or declined.
                </p>

            @else
                <div class="mt-6 rounded-xl border border-dashed border-gray-200 px-6 py-10 text-center">
                    <p class="text-sm font-medium text-gray-700">
                        No appointments yet
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Once students book sessions, you'll see the breakdown here.
                    </p>
                </div>
            @endif
        </div>

        {{-- Quick actions --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">
                Quick Actions
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Manage your counselling appointments and student sessions.
            </p>

            <div class="mt-5 space-y-3">
                <a href="{{ route('counsellor.appointments.index') }}"
                   class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 hover:border-[#E4A024] hover:bg-[#E4A024]/5">

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#2E164E] text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4h6a1 1 0 011 1v1H8V5a1 1 0 011-1zM8 5H6a1 1 0 00-1 1v14a1 1 0 001 1h12a1 1 0 001-1V6a1 1 0 00-1-1h-2M9 12h6M9 16h4" />
                        </svg>
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-[#2E164E]">
                            Review requests
                        </p>
                        <p class="text-xs text-gray-500">
                            See and respond to student bookings
                        </p>
                    </div>

                    @if($pendingAppointments > 0)
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                            {{ $pendingAppointments }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

    </div>
    {{-- Approved appointment calendar --}}
    <section class="mt-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="mb-2 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

                <h2 class="text-xl font-bold text-[#2E164E]">
                    Counselling Calendar
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View your approved counselling sessions by month, week or day.
                </p>
            </div>

            
        </div>

        <div class="p-4 sm:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-[#2E164E]"></span>
                    <span class="text-xs font-medium text-gray-600">
                        Approved session
                    </span>
                </div>

                
            </div>

            <div id="counsellor-calendar" class="min-h-[550px]"></div>

            <div id="calendar-error"
                 class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                Unable to load appointments. Please refresh the page or try again.
            </div>
        </div>
    </section>
</div>

{{-- FullCalendar initialization --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarElement = document.getElementById('counsellor-calendar');
    const errorElement = document.getElementById('calendar-error');

    if (!calendarElement || !window.FullCalendar) {
        console.error('FullCalendar could not be initialized.');
        return;
    }

    const calendar = new window.FullCalendar.Calendar(calendarElement, {
        plugins: [
            window.FullCalendar.dayGridPlugin,
            window.FullCalendar.timeGridPlugin,
            window.FullCalendar.interactionPlugin
        ],

        initialView: 'dayGridMonth',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        buttonText: {
            today: 'Today',
            month: 'Month',
            week: 'Week',
            day: 'Day'
        },

        height: 'auto',
        expandRows: true,
        nowIndicator: true,
        navLinks: true,
        dayMaxEvents: true,
        weekends: true,
        allDaySlot: false,
        slotMinTime: '07:00:00',
        slotMaxTime: '20:00:00',
        firstDay: 1,
        displayEventTime: true,
        eventColor: '#2E164E',
        eventTextColor: '#ffffff',

        events: {
            url: '{{ route('counsellor.calendar.events') }}',
            method: 'GET',

            failure: function () {
                errorElement.classList.remove('hidden');
            }
        },

        eventSourceSuccess: function (content) {
            errorElement.classList.add('hidden');
            return content;
        },

        eventClick: function (info) {
            const event = info.event;
            const details = event.extendedProps;

            const meetingType = details.meeting_type === 'online'
                ? 'Online'
                : 'In Person';

            const start = event.start
                ? event.start.toLocaleString()
                : 'Not specified';

            alert(
                'Approved Counselling Appointment\n\n' +
                'Student: ' + event.title + '\n' +
                'Date and time: ' + start + '\n' +
                'Meeting type: ' + meetingType + '\n' +
                'Duration: ' + details.duration + ' minutes\n\n' +
                'Student message: ' + (details.student_message || 'No message provided')
            );
        },

        eventDidMount: function (info) {
            info.el.style.borderRadius = '6px';
            info.el.style.padding = '2px 4px';
            info.el.style.border = 'none';
        }
    });

    calendar.render();

    // Automatically retrieve newly approved appointments.
    setInterval(function () {
        calendar.refetchEvents();
    }, 30000);
});
</script>

<style>
    #counsellor-calendar {
        font-size: 0.875rem;
    }

    #counsellor-calendar .fc-toolbar-title {
        color: #2E164E;
        font-size: 1.2rem;
        font-weight: 700;
    }

    #counsellor-calendar .fc-button-primary {
        background-color: #2E164E;
        border-color: #2E164E;
        text-transform: capitalize;
        box-shadow: none;
    }

    #counsellor-calendar .fc-button-primary:hover,
    #counsellor-calendar .fc-button-primary:focus {
        background-color: #43246b;
        border-color: #43246b;
        box-shadow: none;
    }

    #counsellor-calendar .fc-button-primary:not(:disabled).fc-button-active {
        background-color: #E4A024;
        border-color: #E4A024;
        color: #2E164E;
    }

    #counsellor-calendar .fc-day-today {
        background-color: rgba(228, 160, 36, 0.08) !important;
    }

    #counsellor-calendar .fc-col-header-cell-cushion,
    #counsellor-calendar .fc-daygrid-day-number {
        color: #2E164E;
        text-decoration: none;
    }

    #counsellor-calendar .fc-event {
        cursor: pointer;
    }

    @media (max-width: 640px) {
        #counsellor-calendar .fc-toolbar {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        #counsellor-calendar .fc-toolbar-chunk {
            display: flex;
            justify-content: center;
        }

        #counsellor-calendar .fc-toolbar-title {
            font-size: 1rem;
        }
    }
</style>
@endsection
