@extends('layouts.admin')

@section('title', 'Support tickets')
@section('header', 'Support tickets')

@section('content')
    @php
        $currentStatus = request('status');
        $tabs = [
            ['label' => 'All', 'value' => null],
            ['label' => 'Open', 'value' => 'open'],
            ['label' => 'Closed', 'value' => 'closed'],
        ];
        $pill = [
            'open' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'closed' => 'bg-slate-100 text-slate-600 ring-slate-300',
        ];
    @endphp

    <div class="max-w-6xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Support tickets</h1>
            <p class="mt-1 text-sm text-slate-500">Read user issues, reply, and close tickets once they are resolved.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-600/20" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Status filter tabs --}}
        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter tickets by status">
            @foreach ($tabs as $tab)
                @php $active = ($currentStatus ?? null) === $tab['value']; @endphp
                <a href="{{ $tab['value'] ? route('admin.support-tickets.index', ['status' => $tab['value']]) : route('admin.support-tickets.index') }}"
                   role="tab" aria-selected="{{ $active ? 'true' : 'false' }}"
                   class="rounded-full px-4 py-1.5 text-sm font-medium {{ $active ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Ticket list --}}
        @forelse ($tickets as $ticket)
            <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="grid gap-6 lg:grid-cols-5">

                    {{-- Ticket details --}}
                    <div class="space-y-3 lg:col-span-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $pill[$ticket->status] ?? 'bg-slate-100 text-slate-700 ring-slate-300' }}">
                                {{ $ticket->status }}
                            </span>
                            <span class="text-xs text-slate-500">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <h2 class="text-lg font-semibold text-slate-900">{{ $ticket->subject }}</h2>

                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700" aria-hidden="true">
                                {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                            </span>
                            <div class="text-sm">
                                <div class="font-medium text-slate-900">{{ $ticket->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $ticket->user->email }}</div>
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-700 whitespace-pre-line">{{ $ticket->message }}</div>
                    </div>

                    {{-- Reply form --}}
                    <div class="lg:col-span-2">
                        <form method="POST" action="{{ route('admin.support-tickets.reply', $ticket) }}" class="flex flex-col gap-3">
                            @csrf
                            @method('PATCH')

                            <label for="reply-{{ $ticket->id }}" class="text-sm font-medium text-slate-700">Your reply</label>
                            <textarea id="reply-{{ $ticket->id }}" name="admin_reply" rows="5" required maxlength="2000"
                                      class="rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">{{ $ticket->admin_reply }}</textarea>

                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="close" value="1"
                                       class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                Close ticket after replying
                            </label>

                            <button type="submit"
                                    class="self-start rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                Save reply
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl bg-white px-5 py-12 text-center text-sm text-slate-500 shadow-sm ring-1 ring-slate-200">
                No support tickets.
            </div>
        @endforelse

        <div>{{ $tickets->links() }}</div>
    </div>
@endsection