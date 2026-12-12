@extends('layouts.admin')

@section('title', 'Users')
@section('header', 'Users')

@section('content')
    @php
        $rolePill = 'bg-slate-100 text-slate-700 ring-slate-300';
    @endphp

    <div class="max-w-6xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Users</h1>
            <p class="mt-1 text-sm text-slate-500">Search accounts, check roles and activate or deactivate access.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-600/20" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-600/20" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.users.index') }}"
              class="flex flex-wrap items-end gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <div class="min-w-[220px] flex-1">
                <label for="filter-search" class="mb-1 block text-sm font-medium text-slate-700">Search name or email</label>
                <input id="filter-search" type="text" name="q" value="{{ $search }}"
                       placeholder="e.g. priya or @college.edu"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="filter-role" class="mb-1 block text-sm font-medium text-slate-700">Role</label>
                <select id="filter-role" name="role"
                        class="rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">All roles</option>
                    @foreach ($roles as $option)
                        <option value="{{ $option }}" @selected($role === $option)>{{ ucfirst(str_replace('_', ' ', $option)) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">
                    Clear
                </a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Name</th>
                            <th scope="col" class="px-5 py-3">Email</th>
                            <th scope="col" class="px-5 py-3">Role</th>
                            <th scope="col" class="px-5 py-3">Company</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700" aria-hidden="true">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-900">{{ $user->name }}</span>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $rolePill }}">
                                        {{ str_replace('_', ' ', $user->role) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-600">{{ $user->company?->name ?? '—' }}</td>

                                <td class="px-5 py-4">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center gap-1.5 text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500" aria-hidden="true"></span> Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-slate-500">
                                            <span class="h-2 w-2 rounded-full bg-slate-400" aria-hidden="true"></span> Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @if ($user->id === auth()->id())
                                        <span class="text-sm text-slate-500">You</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.update-status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                            @if ($user->is_active)
                                                <button type="submit"
                                                        aria-label="Deactivate {{ $user->name }}"
                                                        class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                                                    Deactivate
                                                </button>
                                            @else
                                                <button type="submit"
                                                        aria-label="Activate {{ $user->name }}"
                                                        class="rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2">
                                                    Activate
                                                </button>
                                            @endif
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
@endsection