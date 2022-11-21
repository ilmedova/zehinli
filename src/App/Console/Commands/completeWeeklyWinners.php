<?php

namespace App\Console\Commands;

use Domain\Leagues\Models\League;
use Domain\Wins\Models\Win;
use Illuminate\Console\Command;

class completeWeeklyWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'winners-weekly:finish';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make winners of the week';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $leagues = League::get();
        foreach($leagues as $league){

        }
        //$winners = Win::with()->whereDate('created_at', '<',  Carbon::now()->addDay(-1))->whereDate('created_at', '>',  Carbon::now()->addDay(-8))->get();
        return Command::SUCCESS;
    }
}
