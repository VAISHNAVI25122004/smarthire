<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Active sessions</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        <div class="card">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                    <tr>
                        <th class="py-2">Device</th>
                        <th class="py-2">IP address</th>
                        <th class="py-2">Last active</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($sessions as $session)
                        <tr>
                            <td class="py-3">
                                {{ $session->agent }}
                                @if ($session->current)
                                    <span class="badge bg-brand-100 text-brand-700 ml-2">This device</span>
                                @endif
                            </td>
                            <td class="py-3">{{ $session->ip }}</td>
                            <td class="py-3">{{ $session->last_activity->diffForHumans() }}</td>
                            <td class="py-3 text-right">
                                @unless ($session->current)
                                    <form method="POST" action="{{ route('sessions.destroy', $session->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger" aria-label="Sign out {{ $session->agent }}">Sign out</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3 class="font-semibold mb-2">Sign out of all other devices</h3>
            <p class="muted mb-4">Enter your password to confirm.</p>
            <form method="POST" action="{{ route('sessions.logout-others') }}" class="flex gap-3 items-start">
                @csrf
                <div>
                    <input type="password" name="password" required autocomplete="current-password"
                           aria-label="Your password to confirm"
                           placeholder="Password"
                           class="rounded-md border-gray-300">
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button class="btn-danger">Sign out others</button>
            </form>
        </div>
    </div>
</x-app-layout>