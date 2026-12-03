
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">

    <a href="{{ route('company.opportunities.index') }}"
       class="mb-6 inline-flex text-sm font-medium text-purple-800 hover:text-purple-950">
        &larr; Back to My Opportunities
    </a>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-6 sm:p-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $opportunity->title }}
                    </h1>

                    <p class="mt-2 text-sm text-gray-500">
                        {{ $opportunity->industry ?? 'Industry not specified' }}
                        &bull;
                        {{ $opportunity->location }}
                    </p>
                </div>

                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold
                    {{ $opportunity->status === 'open'
                        ? 'bg-green-100 text-green-700'
                        : ($opportunity->status === 'draft'
                            ? 'bg-gray-100 text-gray-700'
                            : 'bg-red-100 text-red-700') }}">
                    {{ ucfirst($opportunity->status) }}
                </span>
                <a href="{{ route('company.opportunities.edit', $opportunity) }}"
   class="inline-flex w-fit items-center rounded-lg bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white hover:bg-purple-900">
    Edit Opportunity
</a>

@if(in_array($opportunity->status, ['open', 'closed']))
    <form method="POST"
          action="{{ route('company.opportunities.toggle-status', $opportunity) }}"
          onsubmit="return confirm('Are you sure you want to change this opportunity status?');">
        @csrf
        @method('PATCH')

        <button type="submit"
                class="inline-flex items-center rounded-lg px-5 py-3 text-sm font-semibold text-white
                {{ $opportunity->status === 'open'
                    ? 'bg-red-600 hover:bg-red-700'
                    : 'bg-green-600 hover:bg-green-700' }}">
            {{ $opportunity->status === 'open'
                ? 'Close Opportunity'
                : 'Reopen Opportunity' }}
        </button>
    </form>
@endif
@if($opportunity->status === 'draft' && $opportunity->applications_count === 0)
    <form method="POST"
          action="{{ route('company.opportunities.destroy', $opportunity) }}"
          onsubmit="return confirm('Are you sure you want to permanently delete this draft opportunity?');">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="inline-flex items-center rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700">
            Delete Draft
        </button>
    </form>
@endif
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 border-b border-gray-200 bg-gray-50 p-6 sm:grid-cols-3">

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Applications
                </p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $opportunity->applications_count }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Employment Type
                </p>
                <p class="mt-2 font-semibold text-gray-900">
                    {{ ucwords(str_replace('_', ' ', $opportunity->employment_type)) }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Application Deadline
                </p>
                <p class="mt-2 font-semibold text-gray-900">
                    {{ $opportunity->application_deadline
                        ? $opportunity->application_deadline->format('d M Y')
                        : 'No deadline' }}
                </p>
            </div>

        </div>

        <div class="space-y-8 p-6 sm:p-8">

            <section>
                <h2 class="text-lg font-semibold text-gray-900">Description</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $opportunity->description }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">Responsibilities</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $opportunity->responsibilities ?: 'Not provided.' }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">Requirements</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $opportunity->requirements ?: 'Not provided.' }}</p>
            </section>

            <section class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Work Arrangement</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ ucwords(str_replace('_', ' ', $opportunity->work_type)) }}
                    </p>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Number of Positions</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ $opportunity->number_of_positions }}
                    </p>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Salary Range</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ $opportunity->salary_range ?: 'Not specified' }}
                    </p>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Published</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ $opportunity->published_at
                            ? $opportunity->published_at->format('d M Y, h:i A')
                            : 'Not published' }}
                    </p>
                </div>
            </section>

        </div>
            {{-- Applications for this opportunity --}}
    <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-900">
                Applications
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Students who have applied for this opportunity.
            </p>
        </div>

        @forelse($applications as $application)
            <div class="flex flex-col justify-between gap-4 border-b border-gray-100 p-6 sm:flex-row sm:items-center">

                <div>
                    <h3 class="font-semibold text-gray-900">
                        {{ $application->student->user->name }}
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Student Number:
                        {{ $application->student->student_number }}
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Applied:
                        {{ $application->created_at->format('d M Y') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">

                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-800">
                        {{ ucwords(str_replace('_', ' ', $application->status)) }}
                    </span>

                    <a href="{{ route('company.applications.show', $application) }}"
                       class="text-sm font-semibold text-purple-800 hover:text-purple-950">
                        Review Application &rarr;
                    </a>

                </div>
            </div>
        @empty
            <div class="p-8 text-center">
                <p class="font-medium text-gray-700">
                    No applications yet.
                </p>

                <p class="mt-1 text-sm text-gray-500">
                    Applications from students will appear here.
                </p>
            </div>
        @endforelse

        @if($applications->hasPages())
            <div class="border-t border-gray-200 p-6">
                {{ $applications->links() }}
            </div>
        @endif

    </div>
    </div>
</div>
@endsection
