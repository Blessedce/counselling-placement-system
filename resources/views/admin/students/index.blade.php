@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
        <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
            Student Management
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            View student records, search registered students and manage account access.
        </p>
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

    {{-- Search section --}}
    <section class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="font-bold text-[#2E164E]">Find a Student</h2>
            <p class="mt-1 text-sm text-gray-500">
                Search using a student's name, email address or registration number.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.students.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-4-4" />
                </svg>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search by student name, email or registration number..."
                    class="w-full rounded-xl border border-gray-300 py-3 pl-12 pr-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2E164E] focus:ring-2 focus:ring-[#2E164E]/10"
                >
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2E164E] px-6 py-3 text-sm font-semibold text-white transition hover:bg-purple-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-4-4" />
                </svg>
                Search
            </button>

            @if($search)
                <a href="{{ route('admin.students.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    Clear
                </a>
            @endif
        </form>
    </section>

    {{-- Student directory --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#2E164E]">Registered Students</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $students->total() }} student(s) found.
                </p>
            </div>

            <div class="inline-flex w-fit items-center rounded-lg bg-purple-50 px-3 py-2 text-xs font-semibold text-[#2E164E]">
                Student Directory
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-purple-50/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Student</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Registration Number</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Faculty</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Programme</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Year of Study</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Account Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-[#2E164E]">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($students as $student)
                        @php
                            $studentName = $student->user->name ?? 'Unknown Student';
                            $initial = mb_strtoupper(mb_substr(trim($studentName), 0, 1));
                        @endphp

                        <tr class="transition hover:bg-purple-50/30">

                            {{-- Student --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2E164E] text-sm font-bold text-white">
                                        {{ $initial }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $studentName }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $student->user->email ?? 'No email available' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Registration number --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">
                                    {{ $student->student_number }}
                                </span>
                            </td>

                            {{-- Faculty --}}
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $student->faculty ?? 'Not provided' }}
                            </td>

                            {{-- Programme --}}
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $student->programme ?? 'Not provided' }}
                            </td>

                            {{-- Year of study --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $student->year_of_study ?? 'Not provided' }}
                            </td>

                            {{-- Account status --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($student->user->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex flex-col items-start gap-2">

                                    <a href="{{ route('admin.students.show', $student) }}"
                                       class="inline-flex items-center justify-center rounded-lg bg-[#2E164E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-purple-900">
                                        View Profile
                                    </a>

                                    @if($student->user->is_active)
                                        <form method="POST"
                                              action="{{ route('admin.students.update-status', $student) }}"
                                              onsubmit="return confirm('Are you sure you want to deactivate this student account?')">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="is_active" value="0">

                                            <button type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                Deactivate
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST"
                                              action="{{ route('admin.students.update-status', $student) }}">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="is_active" value="1">

                                            <button type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-xs font-semibold text-green-700 transition hover:bg-green-100">
                                                Activate
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-purple-50 text-[#2E164E]">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm9 0v6m-3-3h6" />
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-[#2E164E]">
                                    No Students Found
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    @if($search)
                                        No students match your search. Try another name, email or registration number.
                                    @else
                                        There are currently no registered students.
                                    @endif
                                </p>

                                @if($search)
                                    <a href="{{ route('admin.students.index') }}"
                                       class="mt-4 inline-flex items-center rounded-lg bg-[#2E164E] px-4 py-2 text-sm font-semibold text-white transition hover:bg-purple-900">
                                        Clear Search
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($students->hasPages())
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $students->links() }}
            </div>
        @endif

    </section>

</div>
@endsection