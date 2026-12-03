
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">

    <a href="{{ route('company.opportunities.show', $opportunity) }}"
       class="mb-6 inline-flex text-sm font-medium text-purple-800 hover:text-purple-950">
        &larr; Back to Opportunity
    </a>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="text-2xl font-bold text-gray-900">Edit Placement Opportunity</h1>
        <p class="mt-2 text-sm text-gray-500">
            Update the information for your placement opportunity.
        </p>

        @if($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Please correct the following errors:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('company.opportunities.update', $opportunity) }}"
              class="mt-8 space-y-6">

            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Opportunity Title</label>
                <input type="text" name="title"
                       value="{{ old('title', $opportunity->title) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-purple-700 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Industry</label>
                    <input type="text" name="industry"
                           value="{{ old('industry', $opportunity->industry) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Location</label>
                    <input type="text" name="location"
                           value="{{ old('location', $opportunity->location) }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Work Arrangement</label>
                    <select name="work_type" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                        @foreach(['on_site' => 'On-site', 'remote' => 'Remote', 'hybrid' => 'Hybrid'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('work_type', $opportunity->work_type) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Employment Type</label>
                    <select name="employment_type" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                        @foreach([
                            'internship' => 'Internship',
                            'attachment' => 'Attachment',
                            'graduate_trainee' => 'Graduate Trainee',
                            'full_time' => 'Full-time',
                            'part_time' => 'Part-time',
                            'volunteer' => 'Volunteer'
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('employment_type', $opportunity->employment_type) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="5" required
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('description', $opportunity->description) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Responsibilities</label>
                <textarea name="responsibilities" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('responsibilities', $opportunity->responsibilities) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Requirements</label>
                <textarea name="requirements" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('requirements', $opportunity->requirements) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Number of Positions</label>
                    <input type="number" name="number_of_positions" min="1"
                           value="{{ old('number_of_positions', $opportunity->number_of_positions) }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Salary Range</label>
                    <input type="text" name="salary_range"
                           value="{{ old('salary_range', $opportunity->salary_range) }}"
                           placeholder="e.g. Negotiable"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Application Deadline</label>
                <input type="date" name="application_deadline"
                       value="{{ old('application_deadline', $opportunity->application_deadline?->format('Y-m-d')) }}"
                       min="{{ now()->format('Y-m-d') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                <select name="status" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                    @foreach(['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed', 'filled' => 'Filled'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $opportunity->status) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('company.opportunities.show', $opportunity) }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#2E164E] px-6 py-3 text-sm font-semibold text-white hover:bg-purple-900">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
