<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Save your recovery codes</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="card space-y-4">
                <p class="text-sm text-gray-700">
                    Store these codes somewhere safe. Each one works once, and if you lose your phone they are the only way back in.
                    They will not be shown again.
                </p>

                <div class="grid grid-cols-2 gap-2 font-mono text-sm bg-gray-50 border rounded-md p-4">
                    @foreach ($codes as $code)
                        <div>{{ $code }}</div>
                    @endforeach
                </div>

                <a href="{{ route('dashboard') }}" class="btn-primary w-full">I have saved them, continue</a>
            </div>
        </div>
    </div>
</x-app-layout>