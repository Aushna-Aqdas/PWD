<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BuildingPayment;
use Carbon\Carbon;

class ExpirePayments extends Command
{
    protected $signature = 'payments:expire';
    protected $description = 'Mark pending payments as expired after timeout';

    public function handle()
    {
        $expiredCount = BuildingPayment::where('status', 'PENDING')
            ->where('payment_timeout', '<', now())
            ->where('payment_expired', false)
            ->update([
                'payment_expired' => true,
                'status' => 'EXPIRED'
            ]);

        $this->info("Expired {$expiredCount} pending payments.");

        return Command::SUCCESS;
    }
}
