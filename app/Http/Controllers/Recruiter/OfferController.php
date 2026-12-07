<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\OfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function store(Request $request, Application $application, OfferService $offers): RedirectResponse
    {
        abort_unless($request->user()->can('manage', $application), 403);
        $data = $request->validate([
            'package' => ['required', 'string', 'max:100'],
            'joining_date' => ['nullable', 'date', 'after:today'],
            'expires_at' => ['required', 'date', 'after:now'],
        ]);

        $offers->release($application, $data, $request->user());

        return back()->with('success', 'Offer released.');
    }
}
