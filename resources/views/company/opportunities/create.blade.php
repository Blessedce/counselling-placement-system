 @extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <a href="{{ route('company.opportunities.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] transition hover:text-[#E4A024]">
            <span>←</span>
            Back to My Opportunities
        </a>

        <div class="mt-6">
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                Create Placement Opportunity
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Provide the details below to create a new placement opportunity for students.
            </p>
        </div>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.8 17.5A2 2 0 004.5 20h15a2 2 0 001.7-2.5L13.7 3.9a2 2 0 00-3.4 0z" />
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-800">
                        Please correct the following errors:
                    </p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('company.opportunities.store') }}">
        @csrf

        <div class="space-y-6">

            {{-- Basic information --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2E164E] text-sm font-bold text-white">01</span>
                        <div>
                            <h2 class="font-bold text-[#2E164E]">Basic Information</h2>
                            <p class="mt-1 text-xs text-gray-500">Introduce the opportunity to prospective applicants.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">
                            Opportunity Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title"
                               value="{{ old('title') }}" required maxlength="255"
                               placeholder="e.g. Software Engineering Intern"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                    </div>

                    <div>
                        <label for="industry" class="mb-2 block text-sm font-semibold text-gray-700">
                            Industry
                        </label>
                        <input type="text" name="industry" id="industry"
                               value="{{ old('industry') }}"
                               placeholder="e.g. Information Technology"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                    </div>

                    <div>
                        <label for="location" class="mb-2 block text-sm font-semibold text-gray-700">
                            Location <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="location" id="location"
                               value="{{ old('location') }}" required maxlength="255"
                               placeholder="e.g. Lusaka, Zambia"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                    </div>

                    <div>
                        <label for="work_type" class="mb-2 block text-sm font-semibold text-gray-700">
                            Work Arrangement <span class="text-red-500">*</span>
                        </label>
                        <select name="work_type" id="work_type" required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                            <option value="">Select arrangement</option>
                            <option value="on_site" @selected(old('work_type') === 'on_site')>On-site</option>
                            <option value="remote" @selected(old('work_type') === 'remote')>Remote</option>
                            <option value="hybrid" @selected(old('work_type') === 'hybrid')>Hybrid</option>
                        </select>
                    </div>

                    <div>
                        <label for="employment_type" class="mb-2 block text-sm font-semibold text-gray-700">
                            Employment Type <span class="text-red-500">*</span>
                        </label>
                        <select name="employment_type" id="employment_type" required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                            <option value="">Select employment type</option>
                            @foreach([
                                'internship' => 'Internship',
                                'attachment' => 'Industrial Attachment',
                                'graduate_trainee' => 'Graduate Trainee',
                                'full_time' => 'Full Time',
                                'part_time' => 'Part Time',
                                'volunteer' => 'Volunteer',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('employment_type') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </section>

            {{-- Description --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2E164E] text-sm font-bold text-white">02</span>
                        <div>
                            <h2 class="font-bold text-[#2E164E]">Opportunity Description</h2>
                            <p class="mt-1 text-xs text-gray-500">Explain the role and what successful applicants will be expected to do.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 p-6">

                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="5" required
                                  placeholder="Describe the opportunity, its purpose and what students can expect..."
                                  class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="responsibilities" class="mb-2 block text-sm font-semibold text-gray-700">
                            Responsibilities <span class="text-red-500">*</span>
                        </label>
                        <textarea name="responsibilities" id="responsibilities" rows="5" required
                                  placeholder="List the main duties and responsibilities..."
                                  class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">{{ old('responsibilities') }}</textarea>
                    </div>

                    <div>
                        <label for="requirements" class="mb-2 block text-sm font-semibold text-gray-700">
                            Requirements <span class="text-red-500">*</span>
                        </label>
                        <textarea name="requirements" id="requirements" rows="5" required
                                  placeholder="List the qualifications, skills and experience required..."
                                  class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">{{ old('requirements') }}</textarea>
                    </div>

                </div>
            </section>

            {{-- Additional details --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2E164E] text-sm font-bold text-white">03</span>
                        <div>
                            <h2 class="font-bold text-[#2E164E]">Additional Details</h2>
                            <p class="mt-1 text-xs text-gray-500">Provide information about positions, compensation and application dates.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div>
                        <label for="number_of_positions" class="mb-2 block text-sm font-semibold text-gray-700">
                            Number of Positions <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="number_of_positions" id="number_of_positions"
                               min="1" max="65535" required
                               value="{{ old('number_of_positions', 1) }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                    </div>

                    <div>
                        <label for="salary_range" class="mb-2 block text-sm font-semibold text-gray-700">
                            Salary / Allowance
                        </label>
                        <input type="text" name="salary_range" id="salary_range"
                               value="{{ old('salary_range') }}"
                               placeholder="e.g. K3,000 - K5,000 or Negotiable"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                    </div>

                    <div>
                        <label for="application_deadline" class="mb-2 block text-sm font-semibold text-gray-700">
                            Application Deadline
                        </label>
                        <input type="date" name="application_deadline" id="application_deadline"
                               min="{{ today()->format('Y-m-d') }}"
                               value="{{ old('application_deadline') }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10">
                        <p class="mt-2 text-xs text-gray-400">Leave blank if there is no specific deadline.</p>
                    </div>

                </div>
            </section>

            {{-- Publishing information --}}
            <div class="flex items-start gap-3 rounded-xl border border-[#E4A024]/30 bg-[#E4A024]/5 p-5">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#2E164E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M12 14a3 3 0 10-3-3m3 3v-1m0-10a9 9 0 100 18 9 9 0 000-18z" />
                </svg>
                <div>
                    <h3 class="text-sm font-semibold text-[#2E164E]">Before you publish</h3>
                    <p class="mt-1 text-sm leading-6 text-gray-600">
                        Save your opportunity as a draft if you are not ready to advertise it. Choose Publish Opportunity when the details are complete and you are ready to receive student applications.
                    </p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-200 pt-6 sm:flex-row">

                <a href="{{ route('company.opportunities.index') }}"
                   class="rounded-xl border border-gray-300 bg-white px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit" name="status" value="draft"
                        class="rounded-xl border border-[#2E164E] px-5 py-3 text-sm font-semibold text-[#2E164E] transition hover:bg-purple-50">
                    Save as Draft
                </button>

                <button type="submit" name="status" value="open"
                        class="rounded-xl bg-[#2E164E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-900">
                    Publish Opportunity
                </button>

            </div>

        </div>
    </form>
</div>
@endsection