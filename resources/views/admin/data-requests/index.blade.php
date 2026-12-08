<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="flex gap-4 text-sm">
                <a href="{{ route('admin.data-requests.index') }}" class="underline">All</a>
                <a href="{{ route('admin.data-requests.index', ['status' => 'pending']) }}" class="underline">Pending</a>
                <a href="{{ route('admin.data-requests.index', ['status' => 'completed']) }}" class="underline">Completed</a>
                <a href="{{ route('admin.data-requests.index', ['status' => 'rejected']) }}" class="underline">Rejected</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Requested</th>
                            <th class="p-3">User</th>
                            <th class="p-3">Request</th>
                            <th class="p-3">Reason</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $item)
                            <tr class="border-t align-top">
                                <td class="p-3">{{ $item->created_at->format('d M Y, H:i') }}</td>
                                <td class="p-3">
                                    {{ $item->user->name }}<br>
                                    <span class="text-xs text-gray-500">{{ $item->user->email }}</span>
                                </td>
                                <td class="p-3">{{ $item->type === 'export' ? 'Copy of data' : 'Deletion' }}</td>
                                <td class="p-3">{{ $item->reason ?? '—' }}</td>
                                <td class="p-3 capitalize">
                                    {{ $item->status }}
                                    @if ($item->admin_note)
                                        <p class="text-xs text-gray-600 normal-case mt-1">Note: {{ $item->admin_note }}</p>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if ($item->status === 'pending')
                                        <form method="POST" action="{{ route('admin.data-requests.update', $item) }}" class="flex flex-col gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="border-gray-300 rounded-md text-sm"
                                                    aria-label="Decision for {{ $item->user->name }}'s request">
                                                <option value="completed">Completed</option>
                                                <option value="rejected">Rejected</option>
                                            </select>
                                            <input type="text" name="admin_note" maxlength="1000" placeholder="Note (optional)"
                                                   aria-label="Note for {{ $item->user->name }}'s request"
                                                   class="border-gray-300 rounded-md text-sm">
                                            <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start">Save</button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="6">No data requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>