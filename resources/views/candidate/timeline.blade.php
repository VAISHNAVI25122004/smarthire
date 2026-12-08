<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My timeline</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                @forelse ($events as $event)
                    <div class="border-l-2 border-gray-200 pl-4 pb-5 last:pb-0">
                        <p class="text-xs text-gray-500">{{ $event['at']->format('d M Y, H:i') }}</p>
                        <p class="text-sm font-medium text-gray-800">{{ $event['job'] }}</p>
                        <p class="text-sm text-gray-700">{{ $event['text'] }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No activity yet. Apply to a job to see your timeline here.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>