<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Users</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex flex-wrap gap-3 items-end">
                <div>
                    <label for="filter-search" class="block text-sm text-gray-600">Search name or email</label>
                    <input id="filter-search" type="text" name="q" value="{{ $search }}" class="border-gray-300 rounded-md text-sm">
                </div>
                <div>
                    <label for="filter-role" class="block text-sm text-gray-600">Role</label>
                    <select id="filter-role" name="role" class="border-gray-300 rounded-md text-sm">
                        <option value="">All roles</option>
                        @foreach ($roles as $option)
                            <option value="{{ $option }}" @selected($role === $option)>{{ ucfirst($option) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="px-3 py-2 bg-gray-800 text-white rounded-md text-sm">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 underline text-sm">Clear</a>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Role</th>
                            <th class="p-3">Company</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-t">
                                <td class="p-3">{{ $user->name }}</td>
                                <td class="p-3">{{ $user->email }}</td>
                                <td class="p-3 capitalize">{{ $user->role }}</td>
                                <td class="p-3">{{ $user->company?->name ?? '—' }}</td>
                                <td class="p-3">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                                <td class="p-3">
                                    @if ($user->id === auth()->id())
                                        <span class="text-gray-500">You</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.update-status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                            <button class="px-3 py-1 bg-gray-800 text-white rounded-md">
                                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="6">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>