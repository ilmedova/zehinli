<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('winners-make:daily')->dailyAt('00:01')->timezone('Asia/Ashkhabad');
        $schedule->command('winners-make:weekly')->weeklyOn(1, '00:03')->timezone('Asia/Ashkhabad');
        $schedule->command('winners-make:monthly')->monthlyOn(1, '00:05')->timezone('Asia/Ashkhabad');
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
