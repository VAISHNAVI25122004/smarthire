@php
    $user = Auth::user();
    $navLinks = [
        ['label' => 'Dashboard', 'href' => route('dashboard'), 'active' => request()->is('dashboard', 'admin/dashboard')],
        ['label' => 'Companies', 'href' => url('/admin/companies'), 'active' => request()->is('admin/companies*')],
        ['label' => 'Users', 'href' => url('/admin/users'), 'active' => request()->is('admin/users*')],
        ['label' => 'Data requests', 'href' => url('/admin/data-requests'), 'active' => request()->is('admin/data-requests*')],
        ['label' => 'Support tickets', 'href' => url('/admin/support-tickets'), 'active' => request()->is('admin/support-tickets*')],
        ['label' => 'Audit log', 'href' => url('/admin/audit-log'), 'active' => request()->is('admin/audit-log*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · SmartHire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
<div class="min-h-screen md:flex">
    <aside class="bg-slate-900 text-slate-200 md:w-60 md:h-screen md:sticky md:top-0 flex md:flex-col">
        <div class="px-5 py-5">
            <a href="{{ route('dashboard') }}">
                <x-application-logo class="h-9 w-auto fill-current text-white" />
            </a>
        </div>

        <nav class="flex md:flex-col gap-1 px-3 pb-3 overflow-x-auto md:overflow-visible" aria-label="Admin navigation">
            @foreach ($navLinks as $link)
                <a href="{{ $link['href'] }}" @if ($link['active']) aria-current="page" @endif
                   class="whitespace-nowrap px-3 py-2 rounded-lg text-sm font-medium {{ $link['active'] ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="mt-auto px-3 pb-5 pt-4 border-t border-slate-800 space-y-1 text-sm">
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">Account settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white">Log out</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
            <div class="font-semibold text-slate-900">@yield('header', 'Admin')</div>
            <div class="flex items-center gap-3">
                <x-notification-bell />
                <span class="text-sm text-slate-600">{{ $user->name }}</span>
            </div>
        </header>

        <main class="p-4 sm:p-8">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>