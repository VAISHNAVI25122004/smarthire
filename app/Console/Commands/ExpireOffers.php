<?php

namespace App\Console\Commands;

use App\Services\OfferService;
use Illuminate\Console\Command;

class ExpireOffers extends Command
{
    protected $signature = 'offers:expire';

    protected $description = 'Expire offers that were not answered before their deadline';

    public function handle(OfferService $offers): int
    {
        $count = $offers->expireDue();

        $this->info("Expired {$count} offer(s).");

        return self::SUCCESS;
    }
}
