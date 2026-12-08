<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Support tickets</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="flex gap-4 text-sm">
                <a href="{{ route('admin.support-tickets.index') }}" class="underline">All</a>
                <a href="{{ route('admin.support-tickets.index', ['status' => 'open']) }}" class="underline">Open</a>
                <a href="{{ route('admin.support-tickets.index', ['status' => 'closed']) }}" class="underline">Closed</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Raised</th>
                            <th class="p-3">User</th>
                            <th class="p-3">Ticket</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Reply</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr class="border-t align-top">
                                <td class="p-3">{{ $ticket->created_at->format('d M Y, H:i') }}</td>
                                <td class="p-3">
                                    {{ $ticket->user->name }}<br>
                                    <span class="text-xs text-gray-500">{{ $ticket->user->email }}</span>
                                </td>
                                <td class="p-3 max-w-md">
                                    <div class="font-medium">{{ $ticket->subject }}</div>
                                    <p class="mt-1 whitespace-pre-line">{{ $ticket->message }}</p>
                                </td>
                                <td class="p-3 capitalize">{{ $ticket->status }}</td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('admin.support-tickets.reply', $ticket) }}" class="flex flex-col gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <textarea name="admin_reply" rows="3" required maxlength="2000"
                                                  aria-label="Reply to ticket: {{ $ticket->subject }}"
                                                  class="border-gray-300 rounded-md text-sm">{{ $ticket->admin_reply }}</textarea>
                                        <label class="flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="close" value="1" class="rounded">
                                            Close ticket after replying
                                        </label>
                                        <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm justify-self-start">Save reply</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="5">No support tickets.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $tickets->links() }}</div>
        </div>
    </div>
</x-app-layout>