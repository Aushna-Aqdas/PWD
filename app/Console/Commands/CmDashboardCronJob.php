<?php

namespace App\Console\Commands;

use App\Http\Controllers\HC\allquery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CmDashboardCronJob extends Command
{
    protected $signature = 'cm-dashboard:cron {--force : Refresh even if last run was under 2 minutes ago}';

    protected $description = 'Refresh CM dashboard cache (logs to storage/logs/cm_dashboard_cron_job.log)';

    public function handle(allquery $controller)
    {
        if ($this->option('force')) {
            Cache::forget('last_har2min');
        }

        $result = $controller->runCmDashboardCronJob();
        $this->info($result);

        return 0;
    }
}
