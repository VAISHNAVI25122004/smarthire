<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Announcements</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @forelse ($announcements as $announcement)
                <div class="card">
                    <p class="font-semibold text-gray-900">{{ $announcement->title }}</p>
                    <p class="muted">{{ $announcement->published_at->format('d M Y, H:i') }} · {{ $announcement->creator->name }}</p>
                    <p class="mt-3 text-sm text-gray-700 whitespace-pre-line">{{ $announcement->body }}</p>
                </div>
            @empty
                <p class="muted">No announcements yet.</p>
            @endforelse

            <div>{{ $announcements->links() }}</div>
        </div>
    </div>
</x-app-layout>