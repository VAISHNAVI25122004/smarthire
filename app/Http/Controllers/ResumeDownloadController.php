<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeDownloadController extends Controller
{
    public function show(Request $request, Resume $resume)
    {
        abort_unless($request->user()->can('view', $resume), 403);
        abort_unless(Storage::disk('local')->exists($resume->file_path), 404);

        AuditLog::record('resume.downloaded', $resume, [
            'candidate_profile_id' => $resume->candidate_profile_id,
        ]);

        return Storage::disk('local')->download($resume->file_path, $resume->original_name);
    }
}
