<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Company</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="p-4 bg-white shadow sm:rounded-lg text-sm">
                <p class="font-semibold mb-1">Verification</p>
                @if ($company->isApproved())
                    <p class="text-green-700">
                        Verified until {{ $company->verified_until?->format('d M Y') ?? 'no expiry date set' }}.
                    </p>
                @elseif ($company->verificationExpired())
                    <p class="text-red-700">
                        Verification expired on {{ $company->verified_until->format('d M Y') }}. Upload a renewed document to continue posting jobs.
                    </p>
                @elseif ($company->status === 'rejected')
                    <p class="text-red-700">Rejected: {{ $company->rejection_reason }}</p>
                @else
                    <p class="text-gray-600">Pending review.</p>
                @endif
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="mb-4 text-sm text-gray-600">
                    Status: <strong class="capitalize">{{ $company->status }}</strong>
                    @if ($company->status === 'rejected')
                        . Saving changes will resubmit this company for review.
                    @endif
                </p>

                <form method="POST" action="{{ route('recruiter.company.update') }}">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="name" :value="__('Company name')" />
                        <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $company->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="website" :value="__('Website')" />
                        <x-text-input id="website" name="website" type="url" class="block mt-1 w-full" :value="old('website', $company->website)" />
                        <x-input-error :messages="$errors->get('website')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $company->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex justify-end mt-6">
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-2">Verification document</h3>
                <p class="text-sm text-gray-600 mb-4">Upload a PDF of your company registration or equivalent proof (max 2 MB). Each upload replaces the previous one.</p>

                <form method="POST" action="{{ route('recruiter.company.document') }}" enctype="multipart/form-data">
                    @csrf

                    <x-input-label for="document" :value="__('PDF file')" />
                    <input id="document" name="document" type="file" accept="application/pdf" required class="mt-1 block w-full text-sm">
                    <x-input-error :messages="$errors->has('document') ? [$errors->first('document')] : []" class="mt-2" />

                    @if ($company->verification_submitted_at)
                        <p class="text-xs text-gray-500 mt-2">Last submitted {{ $company->verification_submitted_at->format('d M Y, H:i') }}.</p>
                    @endif

                    <div class="flex justify-end mt-4">
                        <x-primary-button>{{ __('Upload') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>