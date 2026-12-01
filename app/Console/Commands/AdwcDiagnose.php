<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AdwcDiagnose extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'adwc:diagnose {applicant_id} {adwc_application_id?} {--run : Execute sendMkbStageStatus for the applicant}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose ADWC API logging: check adwc_applications, adwc_api_logs and attempt test insert';

    public function handle()
    {
        $applicantId = $this->argument('applicant_id');
        $adwcId = $this->argument('adwc_application_id');

        $this->info("Using DB connection: mysql11\n");

        // Check adwc_applications if adwc id provided
        if ($adwcId) {
            $app = DB::connection('mysql11')->table('adwc_applications')->where('id', $adwcId)->first();
            if ($app) {
                $this->info("Found adwc_applications id={$adwcId}, complaint_number={$app->complaint_number}, source={$app->source}\n");
            } else {
                $this->warn("No adwc_applications row found for id={$adwcId}\n");
            }
        }

        // Describe adwc_api_logs table
        try {
            $cols = DB::connection('mysql11')->select("SHOW COLUMNS FROM adwc_api_logs");
            $this->info("adwc_api_logs columns:");
            foreach ($cols as $c) {
                $this->line(" - {$c->Field} ({$c->Type})");
            }
        } catch (\Exception $e) {
            $this->error("Failed to describe adwc_api_logs: " . $e->getMessage());
            return 1;
        }

        // Attempt test insert
        $payload = json_encode(['test' => 'payload']);
        try {
            $now = now();
            $inserted = DB::connection('mysql11')->table('adwc_api_logs')->insert([
                'applicant_id' => $applicantId,
                'adwc_application_id' => $adwcId,
                'complaint_number' => $adwcId ?? null,
                'stage' => 'diagnose',
                'request_payload' => $payload,
                'response_status' => 200,
                'response_body' => json_encode(['ok' => true]),
                'error_message' => null,
                'created_at' => $now,
            ]);

            if ($inserted) {
                $this->info("Test insert succeeded for applicant_id={$applicantId}\n");
            } else {
                $this->warn("Test insert returned falsy result\n");
            }
        } catch (\Exception $e) {
            $this->error("Test insert failed: " . $e->getMessage());
            if ($e->getPrevious()) {
                $this->error('SQL error: ' . $e->getPrevious()->getMessage());
            }
            return 1;
        }

        // Show last 5 rows for this applicant
        $rows = DB::connection('mysql11')->table('adwc_api_logs')
            ->where('applicant_id', $applicantId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $this->info("Recent adwc_api_logs for applicant {$applicantId}:");
        foreach ($rows as $r) {
            $this->line(" - id={$r->id} stage={$r->stage} created_at={$r->created_at}");
        }

        if ($this->option('run')) {
            $this->info('\n-- Running ApplicationService->sendMkbStageStatus() for applicant ' . $applicantId);
            try {
                $svc = new \App\Services\ApplicationService();
                $svc->sendMkbStageStatus((int) $applicantId, 'diagnose');
                $this->info('Called sendMkbStageStatus successfully; check logs for Prepared ADWC payload and ADWC API calls.');
            } catch (\Exception $e) {
                $this->error('Failed to call sendMkbStageStatus: ' . $e->getMessage());
            }
        }

        return 0;
    }
}
