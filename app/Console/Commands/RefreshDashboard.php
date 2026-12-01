<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\HC\allquery;

class RefreshDashboard extends Command
{
    protected $signature = 'refresh:dashboard';
    protected $description = 'Refresh dashboard cache';
    public function handle() {
        Cache::forget('last_har2min');
        app(allquery::class)->runCmDashboardCronJob();
        $this->info('✅ Dashboard refreshed!');
    }
}