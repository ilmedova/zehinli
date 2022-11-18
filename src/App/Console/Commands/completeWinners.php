<?php

namespace App\Console\Commands;

use Domain\Leagues\Models\League;
use Domain\Users\Models\User;
use Domain\Users\Models\UserQuiz;
use Domain\Wins\Models\Win;
use Illuminate\Console\Command;
use Services\FCM\FcmNotification;

class completeWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'winners:generate';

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
        $quiz_results = UserQuiz::with('user')->whereDate('created_at', Carbon::now()->addDay(-1))
                        ->orderBy('right_count', 'desc')->orderBy('time_spent', 'desc')->take(1000)->get();
        $notification_sender = new FcmNotification();
        for($i=0; $i < count($quiz_results); $i++){
            Win::create([
                'userquiz_id'   => $quiz_results[$i]->id,
                'place'         => $i + 1
            ]);
            $user = User::find($quiz_results[$i]->user_id);
            $user->median_xp = ($user->median_xp + $quiz_results[$i]->actual_xp)/2;
            $league = League::orderBy('from', 'asc')->where('from', '<=', $user->median_xp)->where('to', '>=', $user->median_xp)->first();
            $user->league_id = $league->id;
            $user->save();

            $notification_body = [
                'title' => 'Hello!',
                'body' => 'Hello world!'
            ];
            $data = [
                'id'    => '',
                'title' => '',
                'body'  => '',
                'image' => ''
            ];
            $notification_sender->send($user->fcm_token, $notification_body, $data);
        }

        return Command::SUCCESS;
    }
}
