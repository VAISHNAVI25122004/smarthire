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
    private const DISK = 'local';

    public function show(Request $request): Response
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        abort_unless($profile->photo_path && Storage::disk(self::DISK)->exists($profile->photo_path), 404);

        return Storage::disk(self::DISK)->response($profile->photo_path, null, [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        $newPath = $data['photo']->store('profile-photos', self::DISK);

        if ($profile->photo_path) {
            Storage::disk(self::DISK)->delete($profile->photo_path);
        }

        $profile->photo_path = $newPath;
        $profile->save();

        return back()->with('success', 'Profile photo updated.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        if ($profile->photo_path) {
            Storage::disk(self::DISK)->delete($profile->photo_path);
            $profile->photo_path = null;
            $profile->save();
        }

        return back()->with('success', 'Profile photo removed.');
    }
}