<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Two-factor sign-in</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="card space-y-4">
                <p class="text-sm text-gray-700">Enter the 6-digit code from your authenticator app.</p>

                <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-3">
                    @csrf
                    <x-text-input name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" class="block w-full" placeholder="123456" />
                    <x-input-error :messages="$errors->get('code')" />
                    <button type="submit" class="btn-primary w-full">Verify</button>
                </form>

                <details class="text-sm">
                    <summary class="cursor-pointer underline">Lost your phone? Use a recovery code</summary>
                    <form method="POST" action="{{ route('two-factor.verify') }}" class="mt-3 space-y-3">
                        @csrf
                        <x-text-input name="recovery_code" class="block w-full font-mono" placeholder="XXXX-XXXX" />
                        <button type="submit" class="btn-secondary w-full">Use recovery code</button>
                    </form>
                </details>
            </div>
        </div>
    </div>
</x-app-layout>