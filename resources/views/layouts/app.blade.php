<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CPS Portal') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

@php
    $user = auth()->user();
    $role = $user->role->name ?? '';

    // Initials for the avatar (e.g. "Jane Banda" -> "JB")
    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    // Simple line icons (24x24, stroke-based)
    $icons = [
        'home'      => 'M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6h-6v6H4a1 1 0 01-1-1v-9.5z',
        'briefcase' => 'M4 7h16a1 1 0 011 1v11a1 1 0 01-1 1H4a1 1 0 01-1-1V8a1 1 0 011-1zM9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 13h18',
        'clipboard' => 'M9 4h6a1 1 0 011 1v1H8V5a1 1 0 011-1zM8 5H6a1 1 0 00-1 1v14a1 1 0 001 1h12a1 1 0 001-1V6a1 1 0 00-1-1h-2M9 12h6M9 16h4',
        'document'  => 'M14 3H7a1 1 0 00-1 1v16a1 1 0 001 1h10a1 1 0 001-1V7l-4-4zM14 3v4h4M9 13h6M9 17h6',
        'calendar'  => 'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'users'     => 'M16 19v-1a4 4 0 00-4-4H7a4 4 0 00-4 4v1M9.5 10a3 3 0 100-6 3 3 0 000 6zM21 19v-1a4 4 0 00-3-3.87M16 4.13a3 3 0 010 5.74',
        'building'  => 'M4 21V5a1 1 0 011-1h9a1 1 0 011 1v16M15 9h4a1 1 0 011 1v11M3 21h18M8 8h3M8 12h3M8 16h3',
        'cap'       => 'M12 14l9-5-9-5-9 5 9 5zM5 11.5V16c0 1.5 3.1 3 7 3s7-1.5 7-3v-4.5',
        'shield'    => 'M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3zM9 12l2 2 4-4',
        'logout'    => 'M15 17l5-5-5-5M20 12H9M12 21H5a1 1 0 01-1-1V4a1 1 0 011-1h7',
    ];

    // Navigation per role — same routes and active patterns as before
    $navigation = [
        'Student' => [
            ['route' => 'student.dashboard',            'active' => 'student.dashboard',        'label' => 'Dashboard',            'icon' => 'home'],
            ['route' => 'student.opportunities.index',  'active' => 'student.opportunities.*',  'label' => 'Browse Opportunities', 'icon' => 'briefcase'],
            ['route' => 'student.applications.index',   'active' => 'student.applications.*',   'label' => 'My Applications',      'icon' => 'clipboard'],
            ['route' => 'student.cvs.index',            'active' => 'student.cvs.*',            'label' => 'My CV Documents',      'icon' => 'document'],
            ['route' => 'student.appointments.index',   'active' => 'student.appointments.*',   'label' => 'My Appointments',      'icon' => 'calendar'],
        ],
        'Company' => [
            ['route' => 'company.dashboard',            'active' => 'company.dashboard',        'label' => 'Dashboard',            'icon' => 'home'],
            ['route' => 'company.opportunities.index',  'active' => 'company.opportunities.*',  'label' => 'My Opportunities',     'icon' => 'briefcase'],
            ['route' => 'company.applications.index',   'active' => 'company.applications.*',   'label' => 'Applications',         'icon' => 'clipboard'],
        ],
        'Administrator' => [
            ['route' => 'admin.dashboard',              'active' => 'admin.dashboard',          'label' => 'Dashboard',            'icon' => 'home'],
            ['route' => 'admin.counsellors.index',      'active' => 'admin.counsellors.*',      'label' => 'Counsellor Management','icon' => 'users'],
            ['route' => 'admin.companies.index',        'active' => 'admin.companies.*',        'label' => 'Company Management',   'icon' => 'building'],
            ['route' => 'admin.students.index',         'active' => 'admin.students.*',         'label' => 'Student Management',   'icon' => 'cap'],
            ['route' => 'admin.audit-logs.index',       'active' => 'admin.audit-logs.*',       'label' => 'Audit Logs',           'icon' => 'shield'],
        ],
        'Counsellor' => [
            ['route' => 'counsellor.dashboard',         'active' => 'counsellor.dashboard',     'label' => 'Dashboard',            'icon' => 'home'],
            ['route' => 'counsellor.appointments.index','active' => 'counsellor.appointments.*','label' => 'Appointments',         'icon' => 'calendar'],
        ],
    ];

    $menu = $navigation[$role] ?? [];
@endphp

<div x-data="{ sidebarOpen: false }" @keydown.window.escape="sidebarOpen = false" class="min-h-screen">

    {{-- Mobile sidebar backdrop --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden"
        style="display: none;"
    ></div>

    {{-- ============ Sidebar ============ --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#2E164E] text-white transition-transform duration-200 lg:translate-x-0 lg:transition-none"
    >

        {{-- Branding --}}
        <div class="flex h-20 shrink-0 items-center justify-between px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                  <img
        src="{{ asset('images/zcasu.png') }}"
        alt="ZCAS University Logo"
        class="h-20 w-auto object-contain"
    >
                <div class="leading-tight">
                    <p class="text-base font-bold">CPS Portal</p>
                    <p class="text-xs text-white/60">Counselling &amp; Placement</p>
                </div>
            </a>

            {{-- Close button (mobile only) --}}
            <button
                @click="sidebarOpen = false"
                class="rounded-lg p-1.5 text-white/60 hover:bg-white/10 hover:text-white lg:hidden"
                aria-label="Close navigation"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        {{-- User card --}}
        <div class="mx-4 flex items-center gap-3 rounded-xl bg-white/5 px-4 py-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-sm font-bold text-[#2E164E]">
                {{ $initials }}
            </div>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                @if($role)
                    <span class="mt-0.5 inline-block rounded-full bg-[#E4A024]/20 px-2 py-0.5 text-[11px] font-semibold text-[#E4A024]">
                        {{ $role }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-4 py-6">
            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                Main Menu
            </p>

            <ul class="space-y-1">
                @foreach($menu as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if($isActive) aria-current="page" @endif
                            class="relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                            {{ $isActive
                                ? 'bg-white/10 text-white'
                                : 'text-white/70 hover:bg-white/5 hover:text-white' }}"
                        >
                            @if($isActive)
                                <span class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-[#E4A024]"></span>
                            @endif

                            <svg class="h-5 w-5 shrink-0 {{ $isActive ? 'text-[#E4A024]' : 'text-white/50' }}"
                                 fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] }}" />
                            </svg>

                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Footer: Log out --}}
        <div class="border-t border-white/10 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/5 hover:text-white"
                >
                    <svg class="h-5 w-5 shrink-0 text-white/50" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['logout'] }}" />
                    </svg>
                    Log Out
                </button>
            </form>
        </div>

    </aside>

    {{-- ============ Main content area ============ --}}
    <div class="min-h-screen lg:pl-72">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-gray-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8">

            <div class="flex items-center gap-4">

                {{-- Mobile menu button --}}
                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden"
                    aria-label="Toggle navigation"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div>
                    <p class="text-sm text-gray-500">Welcome back,</p>
                    <h2 class="font-semibold text-gray-900">{{ $user->name }}</h2>
                </div>
            </div>

            <div class="hidden text-sm text-gray-500 sm:block">
                {{ now()->format('l, d F Y') }}
            </div>

        </header>

        {{-- Page heading --}}
        @isset($header)
            <div class="border-b border-gray-200 bg-white px-4 py-5 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        @endisset

        {{-- Page content --}}
        <main class="min-h-[calc(100vh-5rem)]">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>