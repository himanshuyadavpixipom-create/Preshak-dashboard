<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\HolidaySyncService;
use Illuminate\Support\Carbon;
use Exception;

class SyncHolidaysCommand extends Command
{
    protected $signature = 'crm:sync-holidays {year?}';

    protected $description = 'Fetch Indian national holidays/festivals for a year and populate the festivals table.';

    public function handle(HolidaySyncService $service)
    {
        $year = (int) ($this->argument('year') ?: Carbon::now()->year);

        $this->info("Syncing Indian public holidays for {$year}...");

        try {
            $count = $service->syncYear($year);
            $this->info("Synced {$count} holidays into the festivals calendar.");
        } catch (Exception $e) {
            $this->error("Holiday sync failed: " . $e->getMessage());
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
