<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Placement intelligence</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="card">
            <h3 class="font-semibold mb-1">Placement rate by branch</h3>
            <p class="muted mb-4">Verified candidates who were selected, offered or accepted.</p>
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                    <tr><th class="py-2">Branch</th><th class="py-2">Verified</th><th class="py-2">Placed</th><th class="py-2">Rate</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($branches as $row)
                        <tr>
                            <td class="py-2">{{ $row['branch'] }}</td>
                            <td class="py-2">{{ $row['verified'] }}</td>
                            <td class="py-2">{{ $row['placed'] }}</td>
                            <td class="py-2">{{ $row['rate'] }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-3 muted">No verified candidates yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3 class="font-semibold mb-1">Hiring by company</h3>
            <p class="muted mb-4">Applications, candidates shortlisted or further along, and offers made.</p>
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                    <tr><th class="py-2">Company</th><th class="py-2">Applications</th><th class="py-2">Shortlisted+</th><th class="py-2">Offers</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($companies as $row)
                        <tr>
                            <td class="py-2">{{ $row->name }}</td>
                            <td class="py-2">{{ $row->applications }}</td>
                            <td class="py-2">{{ $row->shortlisted ?? 0 }}</td>
                            <td class="py-2">{{ $row->offers ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-3 muted">No companies yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3 class="font-semibold mb-1">Offer summary</h3>
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                    <tr><th class="py-2">Status</th><th class="py-2">Offers</th><th class="py-2">Average package</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($offers as $row)
                        <tr>
                            <td class="py-2 capitalize">{{ $row->status }}</td>
                            <td class="py-2">{{ $row->total }}</td>
                            <td class="py-2">{{ $row->avg_package ? number_format($row->avg_package, 2) : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-3 muted">No offers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>