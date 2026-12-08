<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Companies</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex gap-4 text-sm">
                <a href="{{ route('admin.companies.index') }}" class="underline">All</a>
                <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}" class="underline">Pending</a>
                <a href="{{ route('admin.companies.index', ['status' => 'approved']) }}" class="underline">Approved</a>
                <a href="{{ route('admin.companies.index', ['status' => 'rejected']) }}" class="underline">Rejected</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Company</th>
                            <th class="p-3">Website</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Verified until</th>
                            <th class="p-3">Change status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr class="border-t align-top">
                                <td class="p-3">{{ $company->name }}</td>
                                <td class="p-3">{{ $company->website ?? '—' }}</td>
                                <td class="p-3 capitalize">
                                    {{ $company->status }}
                                    @if ($company->status === 'rejected' && $company->rejection_reason)
                                        <p class="text-xs text-red-700 normal-case mt-1">Reason: {{ $company->rejection_reason }}</p>
                                    @endif
                                    @if ($company->verification_document_path)
                                        <p class="mt-1">
                                            <a href="{{ route('admin.companies.document', $company) }}" class="text-xs underline text-blue-700 normal-case">Verification document</a>
                                        </p>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if ($company->verified_until)
                                        {{ $company->verified_until->format('d M Y') }}
                                        @if ($company->verificationExpired())
                                            <span class="text-xs text-red-700">(expired)</span>
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('admin.companies.update-status', $company) }}" class="flex flex-col gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex gap-2">
                                            <select name="status" class="border-gray-300 rounded-md text-sm"
                                                    aria-label="Status for {{ $company->name }}">
                                                @foreach (['pending', 'approved', 'rejected'] as $option)
                                                    <option value="{{ $option }}" @selected($company->status === $option)>{{ ucfirst($option) }}</option>
                                                @endforeach
                                            </select>
                                            <button class="px-3 py-1 bg-gray-800 text-white rounded-md">Save</button>
                                        </div>
                                        <input type="text" name="rejection_reason" maxlength="1000"
                                               value="{{ old('rejection_reason', $company->status === 'rejected' ? $company->rejection_reason : '') }}"
                                               placeholder="Reason (required when rejecting)"
                                               aria-label="Rejection reason for {{ $company->name }}"
                                               class="border-gray-300 rounded-md text-sm">
                                        @error('rejection_reason')
                                            <p class="text-xs text-red-700">{{ $message }}</p>
                                        @enderror
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="5">No companies found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $companies->links() }}</div>
        </div>
    </div>
</x-app-layout>