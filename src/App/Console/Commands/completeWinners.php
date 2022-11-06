<?php

namespace App\Console\Commands;

use Domain\Users\Models\UserQuiz;
use Illuminate\Console\Command;

class completeWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $quiz_results = UserQuiz::whereDate('created_at', Carbon::now()->addDay(-1))->orderBy()->get();
        return Command::SUCCESS;
    }
}
