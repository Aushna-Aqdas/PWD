<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\inspire::class,
        \App\Console\Commands\allconcession::class,
        \App\Console\Commands\HCBOP_registration::class,
        \App\Console\Commands\HCBOP_inquiry::class,
        \App\Console\Commands\HCBOP_topup::class,
            \App\Console\Commands\HCBOPRegistrationTopUpSS::class,
              \App\Console\Commands\HCBOPRegistrationTopUpS::class,
                \App\Console\Commands\HCBOPRegistrationTopUpSS2::class,
                  \App\Console\Commands\HCBOPRegistrationTopUpS3::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpSS3::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpS4::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpSS4::class,
                        \App\Console\Commands\HCBOPRegistrationTopUpG::class,
                         \App\Console\Commands\HCBOPRegistrationTopUpS5::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpSS5::class,
                \App\Console\Commands\RefreshDashboard::class,
                \App\Console\Commands\CmDashboardCronJob::class,
                                         \App\Console\Commands\HCBOPRegistrationTopUpS6::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpSS6::class,
                      \App\Console\Commands\HCBOPRegistrationTopUpS7::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpSS7::class,
                      \App\Console\Commands\HCBOPRegistrationTopUpS8::class,
                    \App\Console\Commands\HCBOPRegistrationTopUpSS8::class,
                     \App\Console\Commands\HCBOPRegistrationTopUpS9::class,
                      \App\Console\Commands\HCBOPRegistrationTopUpSS9::class,
                       \App\Console\Commands\HCBOPRegistrationTopUpSSS9::class,
                    \App\Console\Commands\HcbopTopUpRunner::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS::class,
                    \App\Console\Commands\HCBOPScheduleTopUpSS::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS3::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS4::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS5::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS6::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS7::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS8::class,
                    \App\Console\Commands\HCBOPScheduleTopUpS9::class,
                    \App\Console\Commands\HCBOPScheduleTopUpGeneric::class,

    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
         $schedule->command('command:inspire')->cron('00 22 31 12 *');
         $schedule->command('command:allconcession')->cron('00 19 31 12 *');
         $schedule->command('command:HCBOP_registration')->cron('00 20 31 12 *');
         $schedule->command('command:HCBOP_inquiry')->cron('00 21 01 12 *');
         $schedule->command('command:HCBOP_topup')->cron('00 21 21 12 *');

          // Existing topup commands (unchanged)
          $schedule->command('hcbop:registration-topup');
            $schedule->command('hcbop:registration-topups');
                  $schedule->command('hcbop:registration-topups2');
                  $schedule->command('hcbop:registration-topups3');
                  $schedule->command('hcbop:registration-topupss3');
                     $schedule->command('hcbop:registration-topups4');
                     $schedule->command('hcbop:registration-topupss4');
                         $schedule->command('hcbop:registration-topupg');
                             $schedule->command('hcbop:registration-topups5');
                     $schedule->command('hcbop:registration-topupss5');
                                                  $schedule->command('hcbop:registration-topups6');
                     $schedule->command('hcbop:registration-topupss6');
                          $schedule->command('hcbop:registration-topups7');
                     $schedule->command('hcbop:registration-topupss7');
                      $schedule->command('hcbop:registration-topups8');
                     $schedule->command('hcbop:registration-topupss8');
                        $schedule->command('hcbop:registration-topups9');
                     $schedule->command('hcbop:registration-topupss9');
                        $schedule->command('hcbop:registration-topupsss9');
                     

        // Optional wake only. Kaam tabhi hota hai jab dashboard Start ne running=true kiya ho.
        // Naya OS cron add nahi. Stop dashboard se, ya remaining 0 pe khud band.
        $schedule->command('hcbop:topup-runner')->everyMinute()->withoutOverlapping(180);

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
