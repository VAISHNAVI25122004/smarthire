<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $company = null;

            if ($data['role'] === 'recruiter') {
                $company = Company::create([
                    'name' => $data['company_name'],
                    'website' => $data['company_website'] ?? null,
                    'description' => $data['company_description'] ?? null,
                    'status' => 'pending',
                ]);
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],   // hashed by the model cast
                'role' => $data['role'],
                'company_id' => $company?->id,
                'is_active' => true,
            ]);

            if ($user->isCandidate()) {
                CandidateProfile::create(['user_id' => $user->id]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
