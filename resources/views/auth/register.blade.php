<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" x-data="{ role: '{{ old('role', 'candidate') }}' }">
        @csrf

        <!-- Role -->
        <div>
            <x-input-label :value="__('I am registering as')" />
            <div class="mt-2 flex gap-6">
                <label class="inline-flex items-center">
                    <input type="radio" name="role" value="candidate" x-model="role" class="text-indigo-600 border-gray-300">
                    <span class="ms-2 text-sm text-gray-700">Candidate (looking for a job)</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="radio" name="role" value="recruiter" x-model="role" class="text-indigo-600 border-gray-300">
                    <span class="ms-2 text-sm text-gray-700">Recruiter (hiring for a company)</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Company fields: recruiters only -->
        <div x-show="role === 'recruiter'" x-cloak class="mt-4 border-t pt-4">
            <p class="text-sm text-gray-600 mb-2">Company details. Your company must be approved by an admin before you can post jobs.</p>

            <x-input-label for="company_name" :value="__('Company name')" />
            <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" :value="old('company_name')" />
            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />

            <div class="mt-4">
                <x-input-label for="company_website" :value="__('Website (optional)')" />
                <x-text-input id="company_website" class="block mt-1 w-full" type="url" name="company_website" :value="old('company_website')" />
                <x-input-error :messages="$errors->get('company_website')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="company_description" :value="__('Description (optional)')" />
                <textarea id="company_description" name="company_description" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('company_description') }}</textarea>
                <x-input-error :messages="$errors->get('company_description')" class="mt-2" />
            </div>
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>