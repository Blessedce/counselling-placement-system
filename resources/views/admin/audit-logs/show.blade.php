@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="mb-8">
        <a href="{{ route('admin.audit-logs.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#2E164E] transition hover:text-purple-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Audit Logs
        </a>

        <div class="mt-5">
            <span class="mb-3 block h-1 w-10 rounded-full bg-[#E4A024]"></span>
            <h1 class="text-2xl font-bold text-[#2E164E] sm:text-3xl">
                Activity Details
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Review the complete record of this system activity, including the changes made.
            </p>
        </div>
    </div>

    {{-- Activity information --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-[#2E164E]">
                Activity Information
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                General information about this recorded activity.
            </p>
        </div>

        <div class="p-6">

            {{-- Activity summary --}}
            <div class="mb-6 rounded-xl bg-purple-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-purple-700">
                    Recorded Action
                </p>
                <div class="mt-2">
                    <span class="inline-flex rounded-full bg-white px-4 py-2 text-sm font-bold text-[#2E164E] ring-1 ring-inset ring-purple-200">
                        {{ ucwords(str_replace('_', ' ', $auditLog->action)) }}
                    </span>
                </div>
                <p class="mt-3 text-sm leading-6 text-gray-700">
                    {{ $auditLog->description ?? 'No description available.' }}
                </p>
            </div>

            <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">

                {{-- Date and time --}}
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Date and Time
                    </dt>
                    <dd class="mt-2 flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <svg class="h-4 w-4 text-[#2E164E]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                        </svg>
                        {{ $auditLog->created_at?->format('d M Y, H:i:s') ?? '—' }}
                    </dd>
                </div>

                {{-- Performed by --}}
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Performed By
                    </dt>
                    <dd class="mt-2 flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-100 text-xs font-bold text-[#2E164E]">
                            {{ mb_strtoupper(mb_substr($auditLog->user?->name ?? 'D', 0, 1)) }}
                        </span>
                        {{ $auditLog->user?->name ?? 'Deleted User' }}
                    </dd>
                </div>

                {{-- IP address --}}
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                        IP Address
                    </dt>
                    <dd class="mt-2 text-sm font-medium text-gray-800">
                        <span class="inline-flex rounded-lg bg-gray-100 px-3 py-1.5 font-mono text-xs">
                            {{ $auditLog->ip_address ?? 'Not recorded' }}
                        </span>
                    </dd>
                </div>

                {{-- Related record --}}
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Related Record
                    </dt>
                    <dd class="mt-2 text-sm font-medium text-gray-800">
                        @if($auditLog->auditable_type)
                            {{ class_basename($auditLog->auditable_type) }}
                            @if($auditLog->auditable_id)
                                <span class="ml-1 rounded-md bg-gray-100 px-2 py-1 text-xs text-gray-600">
                                    #{{ $auditLog->auditable_id }}
                                </span>
                            @endif
                        @else
                            —
                        @endif
                    </dd>
                </div>

                {{-- Record ID --}}
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Audit Reference
                    </dt>
                    <dd class="mt-2 text-sm font-semibold text-gray-800">
                        #{{ $auditLog->id }}
                    </dd>
                </div>

            </dl>
        </div>
    </section>

    {{-- Previous and new values --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- Previous values --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 bg-red-50/60 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-7 7 7-7 7 7" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Previous Values
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Information before the change.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                @forelse(($auditLog->old_values ?? []) as $key => $value)
                    <div class="border-b border-gray-100 py-4 first:pt-0 last:border-0 last:pb-0">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-500">
                            {{ ucwords(str_replace('_', ' ', $key)) }}
                        </p>

                        <p class="mt-2 whitespace-pre-wrap break-words text-sm leading-6 text-gray-700">
                            @if(is_bool($value))
                                {{ $value ? 'Yes' : 'No' }}
                            @elseif(is_array($value))
                                {{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                            @else
                                {{ $value ?? '—' }}
                            @endif
                        </p>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-gray-600">
                            No previous values recorded.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- New values --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 bg-green-50/60 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7 7 7 7-7" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            New Values
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Information after the change.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                @forelse(($auditLog->new_values ?? []) as $key => $value)
                    <div class="border-b border-gray-100 py-4 first:pt-0 last:border-0 last:pb-0">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-500">
                            {{ ucwords(str_replace('_', ' ', $key)) }}
                        </p>

                        <p class="mt-2 whitespace-pre-wrap break-words text-sm leading-6 text-gray-700">
                            @if(is_bool($value))
                                {{ $value ? 'Yes' : 'No' }}
                            @elseif(is_array($value))
                                {{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                            @else
                                {{ $value ?? '—' }}
                            @endif
                        </p>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-gray-600">
                            No new values recorded.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>

    {{-- Back action --}}
    <div class="mt-6">
        <a href="{{ route('admin.audit-logs.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-[#2E164E] px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Audit Logs
        </a>
    </div>

</div>
@endsection