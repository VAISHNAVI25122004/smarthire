@extends('layouts.admin')

@section('title', 'Companies')
@section('header', 'Companies')

@section('content')
    @php
        $currentStatus = request('status');
        $tabs = [
            ['label' => 'All', 'value' => null],
            ['label' => 'Pending', 'value' => 'pending'],
            ['label' => 'Approved', 'value' => 'approved'],
            ['label' => 'Rejected', 'value' => 'rejected'],
        ];
        $pill = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'rejected' => 'bg-red-50 text-red-700 ring-red-600/20',
        ];
    @endphp

    <div class="max-w-6xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Companies</h1>
            <p class="mt-1 text-sm text-slate-500">Approve, reject or update the verification status of employers.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-600/20" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Status filter tabs --}}
        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter companies by status">
            @foreach ($tabs as $tab)
                @php $active = ($currentStatus ?? null) === $tab['value']; @endphp
                <a href="{{ $tab['value'] ? route('admin.companies.index', ['status' => $tab['value']]) : route('admin.companies.index') }}"
                   role="tab" aria-selected="{{ $active ? 'true' : 'false' }}"
                   class="rounded-full px-4 py-1.5 text-sm font-medium {{ $active ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Company</th>
                            <th scope="col" class="px-5 py-3">Website</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3">Verified until</th>
                            <th scope="col" class="px-5 py-3">Change status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($companies as $company)
                            <tr class="align-top hover:bg-slate-50/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-700" aria-hidden="true">
                                            {{ strtoupper(substr($company->name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-900">{{ $company->name }}</span>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $company->website ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $pill[$company->status] ?? 'bg-slate-100 text-slate-700 ring-slate-300' }}">
                                        {{ $company->status }}
                                    </span>

                                    @if ($company->status === 'rejected' && $company->rejection_reason)
                                        <p class="mt-1.5 text-xs text-red-700">Reason: {{ $company->rejection_reason }}</p>
                                    @endif

                                    @if ($company->verification_document_path)
                                        <p class="mt-1.5">
                                            <a href="{{ route('admin.companies.document', $company) }}" class="text-xs font-medium text-blue-600 hover:underline">View verification document</a>
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    @if ($company->verified_until)
                                        {{ $company->verified_until->format('d M Y') }}
                                        @if ($company->verificationExpired())
                                            <span class="ml-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Expired</span>
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.companies.update-status', $company) }}" class="flex w-64 flex-col gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <div class="flex gap-2">
                                            <select name="status"
                                                    aria-label="Status for {{ $company->name }}"
                                                    class="flex-1 rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                                @foreach (['pending', 'approved', 'rejected'] as $option)
                                                    <option value="{{ $option }}" @selected($company->status === $option)>{{ ucfirst($option) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit"
                                                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                                Save
                                            </button>
                                        </div>

                                        <input type="text" name="rejection_reason" maxlength="1000"
                                               value="{{ old('rejection_reason', $company->status === 'rejected' ? $company->rejection_reason : '') }}"
                                               placeholder="Reason (required when rejecting)"
                                               aria-label="Rejection reason for {{ $company->name }}"
                                               class="rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                        @error('rejection_reason')
                                            <p class="text-xs text-red-700">{{ $message }}</p>
                                        @enderror
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">No companies found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $companies->links() }}</div>
    </div>
@endsection