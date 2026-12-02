<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Candidate Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                @if ($profile)
                    <p class="text-gray-700">Your profile is set up. Browsing jobs and applying arrives in a later step.</p>
                @else
                    <p class="text-gray-700">Your profile is not set up yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>