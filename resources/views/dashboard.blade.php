@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">
            Student Dashboard
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Track your placement applications and manage your career opportunities.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Applications</p>
            <p class="mt-3 text-3xl font-bold text-gray-900">
                {{ $totalApplications }}
            </p>
            <a href="{{ route('student.applications.index') }}"
               class="mt-4 inline-block text-sm font-semibold text-purple-800 hover:text-purple-950">
                View applications &rarr;
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Awaiting Review</p>
            <p class="mt-3 text-3xl font-bold text-amber-600">
                {{ $pendingApplications }}
            </p>
            <a href="{{ route('student.applications.index') }}"
               class="mt-4 inline-block text-sm font-semibold text-purple-800 hover:text-purple-950">
                Track applications &rarr;
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Shortlisted</p>
            <p class="mt-3 text-3xl font-bold text-blue-700">
                {{ $shortlistedApplications }}
            </p>
            <a href="{{ route('student.applications.index') }}"
               class="mt-4 inline-block text-sm font-semibold text-purple-800 hover:text-purple-950">
                View status &rarr;
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Accepted</p>
            <p class="mt-3 text-3xl font-bold text-green-700">
                {{ $acceptedApplications }}
            </p>
            <a href="{{ route('student.applications.index') }}"
               class="mt-4 inline-block text-sm font-semibold text-purple-800 hover:text-purple-950">
                View applications &rarr;
            </a>
        </div>

    </div>

    <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">
            Quick Actions
        </h2>

        <div class="mt-5 flex flex-wrap gap-3">

            <a href="{{ route('student.opportunities.index') }}"
               class="rounded-lg bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white hover:bg-purple-900">
                Browse Opportunities
            </a>

            <a href="{{ route('student.applications.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                My Applications
            </a>

            <a href="{{ route('student.cvs.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Manage CV Documents
            </a>

        </div>
    </div>

</div>
@endsection