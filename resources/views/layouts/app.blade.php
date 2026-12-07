<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Apply the saved theme before the page paints -->
        <script>
            (function () {
                try {
                    if (localStorage.getItem('theme') === 'dark') {
                        document.documentElement.classList.add('dark');
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Accessibility: visible keyboard focus -->
        <style>
            a:focus-visible,
            button:focus-visible,
            input:focus-visible,
            select:focus-visible,
            textarea:focus-visible,
            summary:focus-visible {
                outline: 3px solid #1d4ed8;
                outline-offset: 2px;
            }

            /* Dark theme: overrides the light Tailwind colours used across the app. */
            .dark body { background-color: #0f172a; color: #e5e7eb; }
            .dark .bg-white { background-color: #1f2937 !important; }
            .dark .bg-gray-50 { background-color: #374151 !important; }
            .dark .bg-gray-100 { background-color: #111827 !important; }
            .dark .bg-green-100 { background-color: #14532d !important; color: #dcfce7 !important; }
            .dark .bg-red-100 { background-color: #7f1d1d !important; color: #fee2e2 !important; }
            .dark .text-gray-800,
            .dark .text-gray-900,
            .dark .text-gray-700 { color: #e5e7eb !important; }
            .dark .text-gray-600,
            .dark .text-gray-500 { color: #9ca3af !important; }
            .dark .text-green-800,
            .dark .text-green-700 { color: #bbf7d0 !important; }
            .dark .text-red-700,
            .dark .text-red-800 { color: #fecaca !important; }
            .dark .border-gray-200,
            .dark .border-gray-300,
            .dark .border-t { border-color: #4b5563 !important; }
            .dark input,
            .dark select,
            .dark textarea { background-color: #111827; color: #e5e7eb; border-color: #4b5563; }
            .dark a { color: #93c5fd; }
            .dark .shadow,
            .dark .shadow-sm { box-shadow: none; }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <a href="#main-content"
           class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:bg-white focus:text-gray-900 focus:rounded-md focus:shadow">
            Skip to main content
        </a>

        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main id="main-content" tabindex="-1">
                {{ $slot }}
            </main>
        </div>

        <button type="button" id="theme-toggle" aria-label="Switch between light and dark mode"
                class="fixed bottom-4 right-4 z-50 px-3 py-2 rounded-md bg-gray-800 text-white text-sm shadow">
            Dark mode
        </button>

        <script>
            (function () {
                var button = document.getElementById('theme-toggle');

                function label() {
                    button.textContent = document.documentElement.classList.contains('dark') ? 'Light mode' : 'Dark mode';
                }

                button.addEventListener('click', function () {
                    var isDark = document.documentElement.classList.toggle('dark');
                    try {
                        localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    } catch (e) {}
                    label();
                });

                label();
            })();
        </script>
    </body>
</html>