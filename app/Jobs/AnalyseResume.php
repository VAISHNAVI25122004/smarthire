<?php

namespace App\Jobs;

use App\Models\Resume;
use App\Services\ResumeAnalyser;
use App\Services\TimelineAnalyser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class AnalyseResume implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $resumeId) {}

    public function handle(ResumeAnalyser $analyser, TimelineAnalyser $timeline): void
    {
        $resume = Resume::find($this->resumeId);

        if ($resume === null) {
            return;
        }

        $path = Storage::disk('local')->path($resume->file_path);
        $text = $analyser->extractText($path);

        $resume->update([
            'extracted_text' => $text,
            'analysis' => $analyser->analyse($text) + ['timeline' => $timeline->analyse($text)],
            'analysed_at' => now(),
        ]);
    }
}