<?php

namespace App\Console\Commands;

use App\Models\JobPosting;
use Illuminate\Console\Command;

class CloseExpiredDrives extends Command
{
    protected $signature = 'drives:close-expired';

    protected $description = 'Close published drives whose application deadline has passed';

    public function handle(): int
    {
        $closed = JobPosting::where('status', 'published')
            ->whereNotNull('application_deadline')
            ->where('application_deadline', '<=', now())
            ->update(['status' => 'closed']);

        $this->info("Closed {$closed} drive(s).");

        return self::SUCCESS;
    }
}
