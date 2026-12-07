<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\OfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function respond(Request $request, Application $application, OfferService $offers): RedirectResponse
    {
        $data = $request->validate([
            'response' => ['required', 'in:accepted,declined'],
        ]);

        $offers->respond($application, $data['response'], $request->user());

        return back()->with('success', $data['response'] === 'accepted' ? 'Offer accepted.' : 'Offer declined.');
    }
}
