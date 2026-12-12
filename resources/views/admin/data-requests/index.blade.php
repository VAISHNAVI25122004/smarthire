@extends('layouts.admin')

@section('title', 'Data requests')
@section('header', 'Data requests')

@section('content')
    @php
        $currentStatus = request('status');
        $tabs = [
            ['label' => 'All', 'value' => null],
            ['label' => 'Pending', 'value' => 'pending'],
            ['label' => 'Completed', 'value' => 'completed'],
            ['label' => 'Rejected', 'value' => 'rejected'],
        ];
        $pill = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'rejected' => 'bg-red-50 text-red-700 ring-red-600/20',
        ];
    @endphp

    <div class="max-w-6xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data requests</h1>
            <p class="mt-1 text-sm text-slate-500">Review copy-of-data and deletion requests from users.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-600/20" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Status filter tabs --}}
        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter data requests by status">
            @foreach ($tabs as $tab)
                @php $active = ($currentStatus ?? null) === $tab['value']; @endphp
                <a href="{{ $tab['value'] ? route('admin.data-requests.index', ['status' => $tab['value']]) : route('admin.data-requests.index') }}"
                   role="tab" aria-selected="{{ $active ? 'true' : 'false' }}"
                   class="rounded-full px-4 py-1.5 text-sm font-medium {{ $active ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Requested</th>
                            <th scope="col" class="px-5 py-3">User</th>
                            <th scope="col" class="px-5 py-3">Request</th>
                            <th scope="col" class="px-5 py-3">Reason</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $item)
                            <tr class="align-top hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $item->created_at->format('d M Y') }}
                                    <span class="block text-xs text-slate-400">{{ $item->created_at->format('H:i') }}</span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $item->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->user->email }}</div>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $item->type === 'export' ? 'bg-blue-50 text-blue-700 ring-blue-600/20' : 'bg-violet-50 text-violet-700 ring-violet-600/20' }}">
                                        {{ $item->type === 'export' ? 'Copy of data' : 'Deletion' }}
                                    </span>
                                </td>

                                <td class="max-w-xs px-5 py-4 text-slate-600">
                                    {{ $item->reason ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $pill[$item->status] ?? 'bg-slate-100 text-slate-700 ring-slate-300' }}">
                                        {{ $item->status }}
                                    </span>
                                    @if ($item->admin_note)
                                        <p class="mt-1.5 text-xs text-slate-600">Note: {{ $item->admin_note }}</p>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @if ($item->status === 'pending')
                                        <form method="POST" action="{{ route('admin.data-requests.update', $item) }}" class="flex w-64 flex-col gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                    aria-label="Decision for {{ $item->user->name }}'s request"
                                                    class="rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                                <option value="completed">Completed</option>
                                                <option value="rejected">Rejected</option>
                                            </select>

                                            <input type="text" name="admin_note" maxlength="1000" placeholder="Note (optional)"
                                                   aria-label="Note for {{ $item->user->name }}'s request"
                                                   class="rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                            <button type="submit"
                                                    class="self-start rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                                Save decision
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-sm text-slate-400">No action needed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">No data requests.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $requests->links() }}</div>
    </div>
@endsection