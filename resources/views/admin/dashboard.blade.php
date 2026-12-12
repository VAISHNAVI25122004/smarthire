@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="max-w-6xl space-y-8">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">Here is what needs your attention on SmartHire today.</p>
        </div>

        {{-- Stat cards --}}
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total users</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalUsers }}</p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Companies awaiting approval</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $pendingCompanies }}</p>
                @if ($pendingCompanies > 0)
                    <a href="{{ url('/admin/companies') }}" class="mt-2 inline-block text-sm font-medium text-blue-600 hover:underline">Review now &rarr;</a>
                @endif
            </div>
        </div>

        {{-- Quick actions --}}
        <div>
            <h2 class="mb-4 text-lg font-semibold text-slate-900">Manage</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ url('/admin/companies') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 hover:ring-blue-400">
                    <p class="font-semibold text-slate-900 group-hover:text-blue-600">Companies</p>
                    <p class="mt-1 text-sm text-slate-500">Approve and manage employers.</p>
                </a>
                <a href="{{ route('admin.users.index') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 hover:ring-blue-400">
                    <p class="font-semibold text-slate-900 group-hover:text-blue-600">Users</p>
                    <p class="mt-1 text-sm text-slate-500">View accounts and roles.</p>
                </a>
                <a href="{{ url('/admin/data-requests') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 hover:ring-blue-400">
                    <p class="font-semibold text-slate-900 group-hover:text-blue-600">Data requests</p>
                    <p class="mt-1 text-sm text-slate-500">Handle privacy and export requests.</p>
                </a>
                <a href="{{ url('/admin/support-tickets') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 hover:ring-blue-400">
                    <p class="font-semibold text-slate-900 group-hover:text-blue-600">Support tickets</p>
                    <p class="mt-1 text-sm text-slate-500">Reply to user issues.</p>
                </a>
            </div>
        </div>

        {{-- Audit --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-slate-900">Audit log</h2>
                    <p class="mt-1 text-sm text-slate-500">Every admin action is recorded here for accountability.</p>
                </div>
                <a href="{{ url('/admin/audit-log') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View audit log</a>
            </div>
        </div>
    </div>
@endsection