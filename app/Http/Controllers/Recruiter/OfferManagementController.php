<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferManagementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isRecruiter() && $user->company, 403);

        $companyId = $user->company->id;

        $base = Offer::with(['application.candidateProfile.user', 'application.jobPosting'])
            ->whereHas('application.jobPosting', fn ($q) => $q->where('company_id', $companyId));

        $awaiting = (clone $base)
            ->whereIn('status', ['pending', 'offered'])
            ->orderBy('expires_at')
            ->get();

        $accepted = (clone $base)
            ->where('status', 'accepted')
            ->latest('responded_at')
            ->get();

        $closed = (clone $base)
            ->whereIn('status', ['declined', 'expired'])
            ->latest('updated_at')
            ->limit(20)
            ->get();

        $totalOffers = (clone $base)->count();
        $acceptanceRate = $totalOffers > 0 ? round($accepted->count() / $totalOffers * 100) : 0;

        return view('recruiter.offers.index', compact('awaiting', 'accepted', 'closed', 'totalOffers', 'acceptanceRate'));
    }
}