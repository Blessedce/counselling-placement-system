@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <a href="{{ route('company.applications.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] transition hover:text-[#E4A024]">
            <span>←</span>
            Back to Applications
        </a>

        <div class="mt-6">
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                Application Review
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Review the student's information, examine their submitted documents and update their application.
            </p>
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

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="text-sm font-semibold text-red-800">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

        {{-- Applicant details --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Student information --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#2E164E] text-xl font-bold text-white">
                            {{ $studentInitial }}
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-lg font-bold text-[#2E164E]">
                                Student Information
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Applicant profile and academic details
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Full Name</p>
                            <p class="mt-2 text-sm font-semibold text-gray-800">
                                {{ $studentName }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Student Number</p>
                            <p class="mt-2 text-sm font-semibold text-gray-800">
                                {{ $application->student->student_number ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Programme</p>
                            <p class="mt-2 text-sm font-semibold text-gray-800">
                                {{ $application->student->programme ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Faculty</p>
                            <p class="mt-2 text-sm font-semibold text-gray-800">
                                {{ $application->student->faculty ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Phone</p>
                            <p class="mt-2 text-sm font-semibold text-gray-800">
                                {{ $application->student->phone ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Email Address</p>
                            <p class="mt-2 break-all text-sm font-semibold text-gray-800">
                                {{ $application->student->user->email ?? 'N/A' }}
                            </p>
                        </div>

                    </div>
                </div>
            </section>

            {{-- Opportunity information --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <h2 class="font-bold text-[#2E164E]">Placement Opportunity</h2>
                    <p class="mt-1 text-xs text-gray-500">The position the student applied for.</p>
                </div>

                <div class="p-6">
                    <p class="text-lg font-bold text-gray-800">
                        {{ $application->opportunity->title ?? 'Opportunity unavailable' }}
                    </p>
                    <p class="mt-2 text-sm text-gray-500">
                        Application submitted {{ $application->created_at->format('d M Y') }}
                    </p>
                </div>
            </section>

            {{-- Cover letter --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <h2 class="font-bold text-[#2E164E]">Cover Letter</h2>
                    <p class="mt-1 text-xs text-gray-500">Personal statement submitted by the applicant.</p>
                </div>

                <div class="p-6">
                    <p class="whitespace-pre-line text-sm leading-7 text-gray-700">{{ $application->cover_letter ?? 'No cover letter submitted.' }}</p>
                </div>
            </section>

            {{-- Submitted CV --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <h2 class="font-bold text-[#2E164E]">Submitted CV</h2>
                    <p class="mt-1 text-xs text-gray-500">CV document attached to this application.</p>
                </div>

                <div class="p-6">
                    @if($application->cvDocument)
                        <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-gray-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-[#2E164E]">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M8 13h8M8 17h8" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="break-all text-sm font-semibold text-gray-800">
                                        {{ $application->cvDocument->original_filename }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        CV document submitted with this application
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('company.applications.download-cv', $application) }}"
                               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-900">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v3a1 1 0 001 1h14a1 1 0 001-1v-3" />
                                </svg>
                                Download CV
                            </a>
                        </div>
                    @else
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 text-center">
                            <p class="text-sm text-gray-500">
                                No CV was attached to this application.
                            </p>
                        </div>
                    @endif
                </div>
            </section>

        </div>

        {{-- Application review --}}
        <aside class="lg:sticky lg:top-6">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <h2 class="font-bold text-[#2E164E]">Review Application</h2>
                    <p class="mt-1 text-xs text-gray-500">Update the applicant's progress.</p>
                </div>

                <div class="p-6">

                    {{-- Current status --}}
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Current Status
                        </p>
                        <div class="mt-3">
                            <span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                            </span>
                        </div>
                    </div>

                    {{-- Review form --}}
                    <form method="POST"
                          action="{{ route('company.applications.update', $application) }}"
                          class="mt-6 space-y-5">

                        @csrf
                        @method('PATCH')

                        {{-- Status --}}
                        <div>
                            <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                                Application Status <span class="text-red-500">*</span>
                            </label>

                            <select name="status" id="status" required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                                @foreach([
                                    'under_review' => 'Under Review',
                                    'shortlisted' => 'Shortlisted',
                                    'interview' => 'Interview',
                                    'offered' => 'Offered',
                                    'accepted' => 'Accepted',
                                    'rejected' => 'Rejected',
                                ] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $application->status) === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>

                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Internal review notes --}}
                        <div>
                            <label for="review_notes" class="mb-2 block text-sm font-semibold text-gray-700">
                                Internal Review Notes
                            </label>

                            <textarea name="review_notes" id="review_notes" rows="5"
                                      placeholder="Enter internal notes about this applicant..."
                                      class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">{{ old('review_notes', $application->review_notes) }}</textarea>

                            @error('review_notes')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs leading-5 text-gray-400">
                                These notes are for your company's internal reference and are not visible to the student.
                            </p>
                        </div>

                        {{-- Student feedback --}}
                        <div>
                            <label for="company_feedback" class="mb-2 block text-sm font-semibold text-gray-700">
                                Feedback to Student
                            </label>

                            <textarea name="company_feedback" id="company_feedback" rows="5"
                                      placeholder="Enter feedback that the student will be able to see..."
                                      class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">{{ old('company_feedback', $application->company_feedback) }}</textarea>

                            @error('company_feedback')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs leading-5 text-gray-400">
                                This feedback will be visible to the student in their application details.
                            </p>
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#2E164E] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-900">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Update Review
                        </button>

                    </form>
                </div>
            </div>
        </aside>

    </div>
</div>
@endsection