<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Academic verification</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="card overflow-x-auto p-0">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">College</th>
                            <th class="px-4 py-3">Branch</th>
                            <th class="px-4 py-3">Grad. year</th>
                            <th class="px-4 py-3">CGPA</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($profiles as $profile)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ $profile->user->name }}
                                    <div class="muted">{{ $profile->user->email }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $profile->college_name ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $profile->branch ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $profile->graduation_year ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $profile->cgpa ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if ($profile->academic_verified_at)
                                        <span class="badge bg-green-100 text-green-800">Verified</span>
                                    @else
                                        <span class="badge bg-gray-100 text-gray-700">Not verified</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($profile->academic_verified_at)
                                        <form method="POST" action="{{ route('officer.verifications.unverify', $profile) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-secondary">Remove</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('officer.verifications.verify', $profile) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-primary">Verify</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center muted">No candidates yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $profiles->links() }}</div>
        </div>
    </div>
</x-app-layout>