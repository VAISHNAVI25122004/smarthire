@extends('layouts.admin')

@section('title', 'Audit log')
@section('header', 'Audit log')

@section('content')
    <div class="max-w-6xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Audit log</h1>
            <p class="mt-1 text-sm text-slate-500">A record of admin and system actions, including who did what and from where.</p>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">When</th>
                            <th scope="col" class="px-5 py-3">User</th>
                            <th scope="col" class="px-5 py-3">Action</th>
                            <th scope="col" class="px-5 py-3">Subject</th>
                            <th scope="col" class="px-5 py-3">Details</th>
                            <th scope="col" class="px-5 py-3">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $log)
                            <tr class="align-top hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $log->created_at->format('d M Y') }}
                                    <span class="block font-mono text-xs text-slate-400">{{ $log->created_at->format('H:i:s') }}</span>
                                </td>

                                <td class="px-5 py-4">
                                    @if ($log->user)
                                        <span class="font-medium text-slate-900">{{ $log->user->name }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-300">System</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <code class="rounded-md bg-slate-100 px-2 py-1 text-xs text-slate-700">{{ $log->action }}</code>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    @if ($log->subject_type)
                                        {{ class_basename($log->subject_type) }}
                                        <span class="text-xs text-slate-400">#{{ $log->subject_id }}</span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="max-w-sm px-5 py-4 text-xs text-slate-600">
                                    @if (is_array($log->metadata) && count($log->metadata))
                                        <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1">
                                            @foreach ($log->metadata as $key => $value)
                                                <dt class="font-medium text-slate-500">{{ str_replace('_', ' ', $key) }}</dt>
                                                <dd class="break-words text-slate-700">
                                                    {{ is_scalar($value) || $value === null ? (string) $value : json_encode($value) }}
                                                </dd>
                                            @endforeach
                                        </dl>
                                    @elseif ($log->metadata)
                                        <span class="break-all">{{ json_encode($log->metadata) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-500">
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">No activity yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $logs->links() }}</div>
    </div>
@endsection