<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ProfilePhotoController extends Controller
{
    public function show(Request $request): Response
    {
        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        abort_unless(
            $profile->photo_path && Storage::disk('local')->exists($profile->photo_path),
            404
        );

        return Storage::disk('local')->response($profile->photo_path, null, [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        // Private storage: stays in storage/app/private, never the public disk.
        $path = $request->file('photo')->store('profile-photos', 'local');

        if ($profile->photo_path && Storage::disk('local')->exists($profile->photo_path)) {
            Storage::disk('local')->delete($profile->photo_path);
        }

        $profile->update(['photo_path' => $path]);

        return back()->with('success', 'Profile photo updated.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        if ($profile->photo_path && Storage::disk('local')->exists($profile->photo_path)) {
            Storage::disk('local')->delete($profile->photo_path);
        }

        $profile->update(['photo_path' => null]);

        return back()->with('success', 'Profile photo removed.');
    }
}