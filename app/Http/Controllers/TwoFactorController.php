<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->requiresTwoFactor() || $user->hasTwoFactorEnabled()) {
            return redirect()->route('dashboard');
        }

        $google2fa = new Google2FA();

        // The secret lives in the session until the first correct code confirms it.
        $secret = $request->session()->get('two_factor_setup_secret') ?? $google2fa->generateSecretKey();
        $request->session()->put('two_factor_setup_secret', $secret);

        $url = $google2fa->getQRCodeUrl(config('app.name'), $user->email, $secret);

        return view('two-factor.setup', [
            'qr' => $this->qrSvg($url),
            'secret' => $secret,
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'digits:6']]);

        $secret = $request->session()->get('two_factor_setup_secret');

        if (! $secret || ! (new Google2FA())->verifyKey($secret, $data['code'])) {
            throw ValidationException::withMessages([
                'code' => 'That code is not correct. Use the code currently shown in your app.',
            ]);
        }

        $plainCodes = collect(range(1, 10))
            ->map(fn () => Str::upper(Str::random(4)) . '-' . Str::upper(Str::random(4)))
            ->all();

        $user = $request->user();
        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => array_map(fn (string $code) => Hash::make($code), $plainCodes),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget('two_factor_setup_secret');
        $request->session()->put('two_factor_passed', true);

        AuditLog::record('two_factor.enabled', $user, []);

        return redirect()->route('two-factor.recovery-codes')->with('recovery_codes', $plainCodes);
    }

    public function recoveryCodes(Request $request): View|RedirectResponse
    {
        $codes = $request->session()->get('recovery_codes');

        // The codes are shown once. Refreshing later sends the user on.
        if (! $codes) {
            return redirect()->route('dashboard');
        }

        return view('two-factor.recovery-codes', ['codes' => $codes]);
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->requiresTwoFactor() || ! $user->hasTwoFactorEnabled() || $request->session()->get('two_factor_passed')) {
            return redirect()->route('dashboard');
        }

        return view('two-factor.challenge');
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['nullable', 'digits:6'],
            'recovery_code' => ['nullable', 'string', 'max:20'],
        ]);

        $user = $request->user();
        $ok = false;

        if (! empty($data['code'])) {
            $ok = (new Google2FA())->verifyKey($user->two_factor_secret, $data['code']);
        } elseif (! empty($data['recovery_code'])) {
            $ok = $this->useRecoveryCode($user, $data['recovery_code']);
        }

        if (! $ok) {
            AuditLog::record('two_factor.failed', $user, []);

            throw ValidationException::withMessages([
                'code' => 'That code is not correct.',
            ]);
        }

        $request->session()->put('two_factor_passed', true);

        AuditLog::record('two_factor.passed', $user, []);

        return redirect()->intended(route('dashboard'));
    }

    /** Each recovery code works once. Used codes are removed. */
    private function useRecoveryCode(User $user, string $input): bool
    {
        $codes = $user->two_factor_recovery_codes ?? [];
        $input = strtoupper(trim($input));

        foreach ($codes as $index => $hash) {
            if (Hash::check($input, $hash)) {
                unset($codes[$index]);

                $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    private function qrSvg(string $url): string
    {
        $renderer = new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd());

        return (new Writer($renderer))->writeString($url);
    }
}