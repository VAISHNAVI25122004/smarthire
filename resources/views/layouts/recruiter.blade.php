<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Recruiter') · SmartHire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-800">
    @php
        $user = auth()->user();
        $navLinks = [
            ['label' => 'Overview', 'href' => url('/recruiter/dashboard'), 'active' => request()->is('dashboard', 'recruiter/dashboard')],
            ['label' => 'Job postings', 'href' => url('/recruiter/job-postings'), 'active' => request()->is('recruiter/job-postings*')],
            ['label' => 'Pending', 'href' => url('/recruiter/pending'), 'active' => request()->is('recruiter/pending*')],
            ['label' => 'Interviews', 'href' => url('/recruiter/interviews'), 'active' => request()->is('recruiter/interviews*')],
            ['label' => 'Offers', 'href' => url('/recruiter/offers'), 'active' => request()->is('recruiter/offers*')],
            ['label' => 'Analytics', 'href' => url('/recruiter/analytics'), 'active' => request()->is('recruiter/analytics*')],
        ];
    @endphp

    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="bg-slate-900 text-slate-200 md:w-60 md:h-screen md:sticky md:top-0 flex md:flex-col">
            <div class="px-5 py-5 flex items-center gap-2">
                <x-application-logo class="h-8 w-auto fill-current text-white" />
                <span class="text-lg font-semibold text-white">SmartHire</span>
            </div>

            <nav class="flex md:flex-col gap-1 px-3 pb-3 md:pb-0 overflow-x-auto flex-1 text-sm">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="whitespace-nowrap rounded-lg px-3 py-2 {{ $link['active'] ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden md:block px-3 pb-4 space-y-1 text-sm">
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Account settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left rounded-lg px-3 py-2 hover:bg-slate-800">Log out</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Recruiter')</h1>
                <div class="text-sm text-slate-600">{{ $user->name }}</div>
            </header>

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>