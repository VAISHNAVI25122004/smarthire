<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Set up two-factor sign-in</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />

            <div class="card space-y-4">
                <p class="text-sm text-gray-700">1. Open Google Authenticator, Microsoft Authenticator or a similar app, and scan this QR code.</p>
                <div class="flex justify-center">{!! $qr !!}</div>
                <p class="text-sm text-gray-700">Can't scan it? Enter this key in the app instead:
                    <span class="font-mono break-all">{{ $secret }}</span>
                </p>

                <p class="text-sm text-gray-700">2. Type the 6-digit code the app shows.</p>
                <form method="POST" action="{{ route('two-factor.confirm') }}" class="space-y-3">
                    @csrf
                    <x-text-input name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" class="block w-full" placeholder="123456" required />
                    <x-input-error :messages="$errors->get('code')" />
                    <button type="submit" class="btn-primary w-full">Confirm and continue</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>