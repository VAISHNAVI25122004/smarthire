<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="text-sm text-gray-500">Total users</p>
                <p class="text-3xl font-semibold">{{ $totalUsers }}</p>
            </div>
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="text-sm text-gray-500">Companies awaiting approval</p>
                <p class="text-3xl font-semibold">{{ $pendingCompanies }}</p>
            </div>
        </div>
    </div>
</x-app-layout>