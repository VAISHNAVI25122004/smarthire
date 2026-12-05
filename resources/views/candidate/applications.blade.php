<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Applications</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif

            @forelse ($applications as $application)
                <div class="bg-white p-4 shadow sm:rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-semibold">{{ $application->jobPosting->title }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $application->jobPosting->company->name }} · Applied {{ $application->applied_at->format('d M Y') }}
                            </p>
                            <p class="text-sm capitalize">Status: {{ $application->status }}</p>
                            @if ($application->recruitmentStage && $application->status !== 'withdrawn')
                                <p class="text-sm">Current stage: {{ $application->recruitmentStage->name }}</p>
                            @endif
                        </div>

                        @if ($application->status === 'applied')
                            <form method="POST" action="{{ route('candidate.applications.withdraw', $application) }}">
                                @csrf
                                @method('PATCH')
                                <button class="underline text-sm">Withdraw</button>
                            </form>
                        @endif
                    </div>

                    @if ($application->interviews->isNotEmpty())
                        <div class="mt-3 border-t pt-3 text-sm">
                            <p class="font-medium mb-1">Interviews</p>
                            @foreach ($application->interviews as $interview)
                                <p>
                                    {{ $interview->round_name }} · {{ $interview->scheduled_at->format('d M Y, H:i') }}
                                    · {{ ucfirst($interview->mode) }}
                                    @if ($interview->location) — {{ $interview->location }} @endif
                                    · <span class="capitalize">{{ $interview->status }}</span>
                                </p>
                            @endforeach
                        </div>
                    @endif

                    @if ($application->offer)
                        <div class="mt-3 border-t pt-3 text-sm">
                            <p class="font-medium mb-1">Offer</p>
                            <p>
                                {{ $application->offer->package }}
                                @if ($application->offer->joining_date) · Joining {{ $application->offer->joining_date->format('d M Y') }} @endif
                                @if ($application->offer->status === 'pending')
                                    · Respond by {{ $application->offer->expires_at->format('d M Y, H:i') }}
                                @endif
                            </p>

                            @if ($application->offer->status === 'pending' && $application->offer->expires_at->isFuture())
                                <div class="mt-2 flex gap-3">
                                    <form method="POST" action="{{ route('candidate.applications.offer.respond', $application) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="response" value="accepted">
                                        <button class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm">Accept</button>
                                    </form>

                                    <form method="POST" action="{{ route('candidate.applications.offer.respond', $application) }}"
                                          onsubmit="return confirm('Decline this offer? This cannot be undone.');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="response" value="declined">
                                        <button class="px-3 py-1 border border-gray-300 rounded-md text-sm">Decline</button>
                                    </form>
                                </div>
                            @else
                                <p class="capitalize text-gray-600">Offer {{ $application->offer->status }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-gray-700">You have not applied to any jobs yet. <a class="underline" href="{{ route('jobs.index') }}">Browse jobs</a>.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>