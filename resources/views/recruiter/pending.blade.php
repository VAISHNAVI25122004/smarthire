<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Account Pending</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                @if ($company?->status === 'rejected')
                    <p class="text-red-700">
                        Your company registration for <strong>{{ $company->name }}</strong> was not approved.
                        Please contact the platform admin.
                    </p>
                @else
                    <p class="text-gray-700">
                        Your company <strong>{{ $company?->name ?? 'registration' }}</strong> is waiting for admin approval.
                        You can post jobs once it is approved.
                    </p>
                @endif
                    <p class="mt-4"><a class="underline" href="{{ route('recruiter.company.edit') }}">Edit company details</a></p>
                    
            </div>
        </div>
    </div>
</x-app-layout>