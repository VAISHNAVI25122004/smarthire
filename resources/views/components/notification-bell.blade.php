@php
    $user = auth()->user();
    $notifications = $user->notifications()->latest()->take(10)->get();
    $unreadCount = $user->unreadNotifications()->count();
@endphp

<x-dropdown align="right" width="80">
    <x-slot name="trigger">
        <button class="relative inline-flex items-center p-2 text-gray-500 hover:text-gray-800 focus:outline-none"
                aria-label="Notifications{{ $unreadCount > 0 ? ', ' . $unreadCount . ' unread' : '' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
            </svg>
            @if ($unreadCount > 0)
                <span class="absolute top-0 right-0 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-red-600 text-white text-xs font-semibold" aria-hidden="true">
                    {{ $unreadCount }}
                </span>
            @endif
        </button>
    </x-slot>

    <x-slot name="content">
        <div class="px-4 py-2 flex justify-between items-center border-b border-gray-200">
            <span class="font-semibold text-sm">Notifications</span>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs underline text-gray-600">Mark all read</button>
                </form>
            @endif
        </div>

        @forelse ($notifications as $notification)
            <a href="{{ $notification->data['url'] ?? '#' }}"
               class="block px-4 py-3 text-sm border-b border-gray-100 hover:bg-gray-50 {{ $notification->read_at ? 'text-gray-500' : 'font-medium text-gray-900' }}">
                {{ $notification->data['message'] ?? 'Notification' }}
                <div class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
            </a>
        @empty
            <div class="px-4 py-3 text-sm text-gray-500">No notifications yet.</div>
        @endforelse
    </x-slot>
</x-dropdown>