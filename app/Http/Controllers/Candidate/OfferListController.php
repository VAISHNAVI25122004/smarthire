<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferListController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $offers = Offer::query()
            ->whereHas('application', fn ($q) => $q->where('candidate_profile_id', $profile->id))
            ->with('application.jobPosting.company')
            ->latest('created_at')
            ->get();

        return view('candidate.offers', [
            'offers' => $offers,
            'hasAccepted' => $offers->contains(fn (Offer $offer) => $offer->status === 'accepted'),
        ]);
    }
}