<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Help and support</h2>
        <p class="mt-1 text-sm text-gray-600">Report a problem or ask a question. An administrator will reply here.</p>
    </header>

    @if (session('ticket_success'))
        <p class="mt-3 text-sm text-green-700">{{ session('ticket_success') }}</p>
    @endif

    <form method="POST" action="{{ route('support-tickets.store') }}" class="mt-4 space-y-3">
        @csrf

        <div>
            <x-input-label for="ticket_subject" :value="__('Subject')" />
            <x-text-input id="ticket_subject" name="subject" class="block mt-1 w-full" :value="old('subject')" required maxlength="150" />
            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="ticket_message" :value="__('Message')" />
            <textarea id="ticket_message" name="message" rows="4" maxlength="2000" required class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('message') }}</textarea>
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
        </div>

        <x-primary-button>{{ __('Submit ticket') }}</x-primary-button>
    </form>

    @php($myTickets = \App\Models\SupportTicket::where('user_id', auth()->id())->latest()->get())
    @if ($myTickets->isNotEmpty())
        <ul class="mt-6 space-y-3 text-sm">
            @foreach ($myTickets as $ticket)
                <li class="border rounded p-3">
                    <div class="font-medium">{{ $ticket->subject }}</div>
                    <div class="text-xs text-gray-500">
                        {{ $ticket->created_at->format('d M Y') }} · <span class="capitalize">{{ $ticket->status }}</span>
                    </div>
                    @if ($ticket->admin_reply)
                        <div class="mt-2 p-2 bg-gray-50 rounded">
                            <span class="font-medium">Reply:</span> {{ $ticket->admin_reply }}
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>