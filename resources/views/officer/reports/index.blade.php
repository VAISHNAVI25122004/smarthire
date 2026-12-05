<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="card">
                <p class="font-semibold text-gray-900">Candidates report</p>
                <p class="muted mt-1">One row per application, with college details, verification status, drive, status and offer.</p>
                <a href="{{ route('officer.reports.applicants') }}" class="btn-primary mt-4">Download CSV</a>
            </div>

            <div class="card">
                <p class="font-semibold text-gray-900">Drive summary</p>
                <p class="muted mt-1">One row per drive, with the number of applicants at each current status.</p>
                <a href="{{ route('officer.reports.placements') }}" class="btn-primary mt-4">Download CSV</a>
            </div>
        </div>
    </div>
</x-app-layout>