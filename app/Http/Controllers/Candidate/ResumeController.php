<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResumeUploadRequest;
use App\Jobs\AnalyseResume;
use App\Models\CandidateProfile;
use App\Services\MalwareScanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);

        return view('candidate.resumes', [
            'resumes' => $profile->resumes()->latest('uploaded_at')->get(),
        ]);
    }

    public function store(ResumeUploadRequest $request): RedirectResponse
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $request->user()->id]);
        $file = $request->file('resume');

        // Scan the uploaded file before it is saved. An infected or unscannable file is never stored.
        try {
            if (! app(MalwareScanner::class)->isClean($file->getRealPath())) {
                return back()->withErrors(['resume' => 'This file was flagged as unsafe and was not uploaded.']);
            }
        } catch (\RuntimeException $e) {
            Log::error('Resume malware scan failed: '.$e->getMessage());

            return back()->withErrors(['resume' => 'We could not check this file right now. Please try again later.']);
        }

        // Saved to storage/app/private/resumes with a random name. Never in public/.
        $path = $file->store('resumes', 'local');

        try {
            $resume = DB::transaction(function () use ($profile, $file, $path) {
                // Keep old rows for history; only the newest is current.
                $profile->resumes()->where('is_current', true)->update(['is_current' => false]);

                return $profile->resumes()->create([
                    'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'is_current' => true,
                    'uploaded_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            // Database failed, so remove the file we just stored.
            Storage::disk('local')->delete($path);
            throw $e;
        }

        // Read and analyse the PDF in the background.
        AnalyseResume::dispatch($resume->id);

        return redirect()->route('candidate.resumes.index')
            ->with('success', 'Resume uploaded.');
    }
}