<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Account Pending</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                @if ($company?->status === 'rejected')
                    <p class="text-red-700">
                        Your company registration for <strong>{{ $company->name }}</strong> was not approved.
                    </p>
                    @if ($company->rejection_reason)
                        <p class="text-sm text-gray-700">
                            <strong>Reason:</strong> {{ $company->rejection_reason }}
                        </p>
                    @endif
                    <p class="text-sm text-gray-700">
                        Update your details or upload a corrected document, then save. Your company will be sent back for review.
                    </p>
                @elseif ($company?->verificationExpired())
                    <p class="text-red-700">
                        The verification for <strong>{{ $company->name }}</strong> expired on {{ $company->verified_until->format('d M Y') }}.
                    </p>
                    <p class="text-sm text-gray-700">
                        Upload a renewed verification document to continue posting jobs.
                    </p>
                @else
                    <p class="text-gray-700">
                        Your company <strong>{{ $company?->name ?? 'registration' }}</strong> is waiting for admin approval.
                        You can post jobs once it is approved.
                    </p>
                    @if ($company && ! $company->verification_document_path)
                        <p class="text-sm text-gray-700">
                            Upload a verification document to speed up the review.
                        </p>
                    @endif
                @endif

                <p>
                    <a class="underline" href="{{ route('recruiter.company.edit') }}">
                        {{ $company?->verification_document_path ? 'Edit company details or upload a new document' : 'Edit company details and upload a document' }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>