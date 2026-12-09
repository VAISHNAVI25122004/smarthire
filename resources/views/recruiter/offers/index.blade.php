@extends('layouts.recruiter')

@section('title', 'Offers')
@section('header', 'Offers')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Offer management</h2>
            <p class="text-sm text-slate-500">Track offers waiting for a response and the ones already accepted.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Total offers</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $totalOffers }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Awaiting response</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $awaiting->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Accepted</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $accepted->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-sm text-slate-500">Acceptance rate</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ $acceptanceRate }}%</p>
            </div>
        </div>

        <section class="space-y-4">
            <h3 class="font-semibold text-slate-900">Awaiting response</h3>
            @forelse ($awaiting as $offer)
                @include('recruiter.offers._card', ['offer' => $offer, 'group' => 'open'])
            @empty
                <p class="text-sm text-slate-500 bg-white rounded-xl border border-slate-200 p-5">No offers are waiting for a response.</p>
            @endforelse
        </section>

        <section class="space-y-4">
            <h3 class="font-semibold text-slate-900">Accepted</h3>
            @forelse ($accepted as $offer)
                @include('recruiter.offers._card', ['offer' => $offer, 'group' => 'accepted'])
            @empty
                <p class="text-sm text-slate-500 bg-white rounded-xl border border-slate-200 p-5">No accepted offers yet.</p>
            @endforelse
        </section>

        <section class="space-y-4">
            <h3 class="font-semibold text-slate-900">Declined or expired</h3>
            @forelse ($closed as $offer)
                @include('recruiter.offers._card', ['offer' => $offer, 'group' => 'closed'])
            @empty
                <p class="text-sm text-slate-500 bg-white rounded-xl border border-slate-200 p-5">No declined or expired offers.</p>
            @endforelse
        </section>
    </div>
@endsection