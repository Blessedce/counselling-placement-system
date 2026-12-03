
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>

        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            My CV Documents
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            Manage your CV documents and keep your application profile up to date.
        </p>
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

    {{-- Upload section --}}
    <section class="mb-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2E164E]/5 text-[#2E164E]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#2E164E]">
                        Upload a New CV
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Add your latest CV to your student profile.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">

            {{-- Important information --}}
            <div class="rounded-xl border border-[#E4A024]/30 bg-[#E4A024]/[0.06] p-5">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 shrink-0 text-[#8a5c0a]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.3 3.9 2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3l-7.5-13.1a2 2 0 00-3.4 0z" />
                    </svg>

                    <p class="text-sm font-bold text-[#2E164E]">
                        Important Information
                    </p>
                </div>

                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    <li class="flex gap-2">
                        <span class="font-bold text-[#E4A024]">•</span>
                        Accepted formats: PDF, DOC and DOCX.
                    </li>
                    <li class="flex gap-2">
                        <span class="font-bold text-[#E4A024]">•</span>
                        Maximum file size: 5 MB.
                    </li>
                    <li class="flex gap-2">
                        <span class="font-bold text-[#E4A024]">•</span>
                        Uploading a new CV replaces your current CV.
                    </li>
                    <li class="flex gap-2">
                        <span class="font-bold text-[#E4A024]">•</span>
                        Previous versions remain available in your CV history.
                    </li>
                </ul>
            </div>

            {{-- Upload form --}}
            <form method="POST"
                  action="{{ route('student.cvs.store') }}"
                  enctype="multipart/form-data"
                  class="mt-6">

                @csrf

                <div>
                    <label for="cv" class="mb-2 block text-sm font-semibold text-gray-700">
                        Select CV Document
                    </label>

                    <input
                        type="file"
                        name="cv"
                        id="cv"
                        accept=".pdf,.doc,.docx"
                        required
                        class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 shadow-sm file:mr-4 file:border-0 file:bg-[#2E164E] file:px-5 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-[#3d2065] focus:border-[#2E164E] focus:outline-none focus:ring-2 focus:ring-[#2E164E]/20"
                    >

                    @error('cv')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="mt-5 inline-flex items-center justify-center gap-2 rounded-lg bg-[#2E164E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3d2065] focus:outline-none focus:ring-2 focus:ring-[#2E164E] focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4" />
                    </svg>
                    Upload CV
                </button>

            </form>
        </div>
    </section>

    {{-- CV history --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-[#2E164E]">
                    CV History
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View and download your previously uploaded CV documents.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-[#2E164E]/5 px-4 py-1.5 text-sm font-semibold text-[#2E164E]">
                {{ $cvDocuments->total() }}
                {{ \Illuminate\Support\Str::plural('document', $cvDocuments->total()) }}
            </span>
        </div>

        <div class="p-6">

            @if($cvDocuments->isEmpty())

                {{-- Empty state --}}
                <div class="rounded-2xl border-2 border-dashed border-gray-200 px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E164E]/5 text-[#2E164E]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h8" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                        No CV documents uploaded yet
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Upload your CV using the form above to get started.
                    </p>
                </div>

            @else

                {{-- CV table --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[650px] text-left text-sm">

                        <thead class="bg-[#2E164E]/[0.04] text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-4 py-4 font-semibold">Document</th>
                                <th class="px-4 py-4 font-semibold">Upload Date</th>
                                <th class="px-4 py-4 font-semibold">File Size</th>
                                <th class="px-4 py-4 font-semibold">Status</th>
                                <th class="px-4 py-4 text-right font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach($cvDocuments as $cv)
                                <tr class="transition hover:bg-gray-50">

                                    {{-- Document --}}
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#2E164E]/5 text-xs font-bold text-[#2E164E]">
                                                {{ strtoupper(pathinfo($cv->original_filename, PATHINFO_EXTENSION)) }}
                                            </div>

                                            <div class="min-w-0">
                                                <p class="break-all font-semibold text-gray-800">
                                                    {{ $cv->original_filename }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-400">
                                                    CV Document
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Upload date --}}
                                    <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                        {{ $cv->uploaded_at?->format('d M Y, H:i') ?? 'N/A' }}
                                    </td>

                                    {{-- File size --}}
                                    <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                        {{ number_format($cv->file_size / 1024, 1) }} KB
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-4 py-4">
                                        @if($cv->is_current)
                                            <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Current
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                Replaced
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Download --}}
                                    <td class="px-4 py-4 text-right">
                                        <a href="{{ route('student.cvs.download', $cv) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-[#2E164E]/20 px-4 py-2 text-xs font-semibold text-[#2E164E] transition hover:bg-[#2E164E] hover:text-white">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 5-5m-5 5-5-5M4 17v4h16v-4" />
                                            </svg>
                                            Download
                                        </a>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $cvDocuments->links() }}
                </div>

            @endif

        </div>
    </section>

</div>
@endsection
