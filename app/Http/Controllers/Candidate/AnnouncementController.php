<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('candidate.announcements', [
            'announcements' => Announcement::with('creator')
                ->published()
                ->latest('published_at')
                ->paginate(15),
        ]);
    }
}
