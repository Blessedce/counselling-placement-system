@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('student.opportunities.show', $opportunity) }}"
       class="inline-flex items-center text-sm font-semibold text-purple-900 hover:text-purple-700">
        &larr; Back to opportunity
    </a>
</div>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Apply for Placement</h1>
    <p class="mt-2 text-sm text-gray-600">
        You are applying for:
        <span class="font-semibold text-gray-900">{{ $opportunity->title }}</span>
    </p>
</div>

<div class="max-w-3xl">

    @if($cvDocuments->isEmpty())

        <div class="rounded-lg border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
            You do not have a current CV uploaded.
            Please upload a CV before applying.
        </div>

    @else

        <form method="POST"
              action="{{ route('student.opportunities.apply.store', $opportunity) }}"
              class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            @csrf

            <div class="space-y-6 p-6">

                <div>
                    <label for="cv_document_id" class="block text-sm font-semibold text-gray-900">
                        Select your CV <span class="text-red-600">*</span>
                    </label>

                    <select id="cv_document_id"
                            name="cv_document_id"
                            required
                            class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-purple-900 focus:outline-none focus:ring-1 focus:ring-purple-900 @error('cv_document_id') border-red-300 @enderror">

                        <option value="">Choose a CV</option>

                        @foreach($cvDocuments as $cv)
                            <option value="{{ $cv->id }}"
                                {{ old('cv_document_id') == $cv->id ? 'selected' : '' }}>
                                {{ $cv->original_filename }}
                            </option>
                        @endforeach

                    </select>

                    @error('cv_document_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cover_letter" class="block text-sm font-semibold text-gray-900">
                        Cover Letter
                    </label>

                    <textarea id="cover_letter"
                              name="cover_letter"
                              rows="8"
                              maxlength="10000"
                              placeholder="Explain why you are interested in this opportunity and why you would be a good candidate..."
                              class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-purple-900 focus:outline-none focus:ring-1 focus:ring-purple-900 @error('cover_letter') border-red-300 @enderror">{{ old('cover_letter') }}</textarea>

                    @error('cover_letter')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    Please review your CV and cover letter before submitting.
                    You can only apply once for this opportunity.
                </div>

            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('student.opportunities.show', $opportunity) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-purple-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                    Submit Application
                </button>
            </div>

        </form>

    @endif

</div>
@endsection