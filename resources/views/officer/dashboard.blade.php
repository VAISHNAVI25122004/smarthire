<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Placement Office</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('officer.verifications.index') }}" class="card block hover:shadow-md transition">
                <p class="muted">Academic records awaiting verification</p>
                <p class="text-3xl font-semibold mt-2">{{ $unverifiedCount }}</p>
            </a>
            <a href="{{ route('officer.announcements.index') }}" class="card block hover:shadow-md transition">
                <p class="muted">Announcements published</p>
                <p class="text-3xl font-semibold mt-2">{{ $announcementCount }}</p>
            </a>
            <a href="{{ route('officer.intelligence') }}" class="card block hover:shadow-md transition">
                <p class="muted">Placement intelligence</p>
                <p class="text-3xl font-semibold mt-2">View report</p>
            </a>
        </div>
    </div>
</x-app-layout>