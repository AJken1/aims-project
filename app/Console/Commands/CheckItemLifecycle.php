<?php

namespace App\Console\Commands;

use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckItemLifecycle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-lifecycle';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check item lifecycle and update statuses (5-year flagging, expiration alerts)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking item lifecycle...');

        $updated = 0;

        // Check for items exceeding 5-year lifecycle
        $itemsExceedingLifecycle = Item::whereNotNull('acquisition_date')
            ->where('status', '!=', 'unserviceable')
            ->get()
            ->filter(function ($item) {
                return $item->hasExceededLifecycle();
            });

        foreach ($itemsExceedingLifecycle as $item) {
            $item->status = 'unserviceable';
            $item->saveQuietly();
            $updated++;
            $this->line("Flagged item '{$item->name}' as unserviceable (exceeded 5-year lifecycle)");
        }

        // Check for items expiring within 30 days
        $expiringItems = Item::whereNotNull('expiration_date')
            ->where('expiration_date', '<=', Carbon::now()->addDays(30))
            ->where('expiration_date', '>', Carbon::now())
            ->where('status', '!=', 'expiring')
            ->get();

        foreach ($expiringItems as $item) {
            $item->status = 'expiring';
            $item->saveQuietly();
            $updated++;
            $this->line("Flagged item '{$item->name}' as expiring (expires on {$item->expiration_date->format('Y-m-d')})");
        }

        $this->info("Lifecycle check complete. Updated {$updated} items.");

        return Command::SUCCESS;
    }
}
