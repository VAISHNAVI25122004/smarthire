<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Your data</h2>
        <p class="mt-1 text-sm text-gray-600">Request a copy of your data, or ask us to delete it. An administrator reviews every request.</p>
    </header>

    @if (session('success'))
        <p class="mt-3 text-sm text-green-700">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('data-requests.store') }}" class="mt-4 space-y-3">
        @csrf

        <div>
            <x-input-label for="request_type" :value="__('Request type')" />
            <select id="request_type" name="type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                <option value="export">Copy of my data</option>
                <option value="deletion">Delete my data</option>
            </select>
            <x-input-error :messages="$errors->get('type')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="request_reason" :value="__('Reason (optional)')" />
            <textarea id="request_reason" name="reason" rows="3" maxlength="1000" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('reason') }}</textarea>
            <x-input-error :messages="$errors->get('reason')" class="mt-2" />
        </div>

        <x-primary-button>{{ __('Send request') }}</x-primary-button>
    </form>

    @php($myRequests = \App\Models\DataRequest::where('user_id', auth()->id())->latest()->get())
    @if ($myRequests->isNotEmpty())
        <ul class="mt-6 space-y-2 text-sm">
            @foreach ($myRequests as $item)
                <li>
                    {{ $item->created_at->format('d M Y') }}: {{ $item->type === 'export' ? 'Copy of data' : 'Deletion' }}
                    · <span class="capitalize">{{ $item->status }}</span>
                    @if ($item->admin_note) — {{ $item->admin_note }} @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>