<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Announcements</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="POST" action="{{ route('officer.announcements.store') }}" class="card space-y-4">
                @csrf
                <div>
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title')" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="body" :value="__('Message')" />
                    <textarea id="body" name="body" rows="5" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-2" />
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Publish</button>
                </div>
            </form>

            @forelse ($announcements as $announcement)
                <div class="card">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $announcement->title }}</p>
                            <p class="muted">{{ $announcement->published_at?->format('d M Y, H:i') }} · {{ $announcement->creator->name }}</p>
                        </div>
                        <form method="POST" action="{{ route('officer.announcements.destroy', $announcement) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Delete</button>
                        </form>
                    </div>
                    <p class="mt-3 text-sm text-gray-700 whitespace-pre-line">{{ $announcement->body }}</p>
                </div>
            @empty
                <p class="muted">No announcements yet.</p>
            @endforelse

            <div>{{ $announcements->links() }}</div>
        </div>
    </div>
</x-app-layout>