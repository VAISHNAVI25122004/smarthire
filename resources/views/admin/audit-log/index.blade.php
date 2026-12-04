<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Audit log</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">When</th>
                            <th class="p-3">User</th>
                            <th class="p-3">Action</th>
                            <th class="p-3">Subject</th>
                            <th class="p-3">Details</th>
                            <th class="p-3">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr class="border-t align-top">
                                <td class="p-3 whitespace-nowrap">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                                <td class="p-3">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="p-3">{{ $log->action }}</td>
                                <td class="p-3">
                                    {{ $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—' }}
                                </td>
                                <td class="p-3 text-xs text-gray-600">
                                    {{ $log->metadata ? json_encode($log->metadata) : '—' }}
                                </td>
                                <td class="p-3">{{ $log->ip_address ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="6">No activity yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>