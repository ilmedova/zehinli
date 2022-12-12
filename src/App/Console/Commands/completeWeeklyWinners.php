<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Domain\Leagues\Models\League;
use Domain\Notifications\Models\Notification;
use Domain\Quizes\Models\Quiz;
use Domain\Users\Models\UserQuiz;
use Domain\Wins\Models\Win;
use Illuminate\Console\Command;
use Services\FCM\FcmNotification;

class completeWeeklyWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'winners-make:weekly';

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
        $notification_sender = new FcmNotification();
        foreach($leagues as $current_league){
            $quizes = Quiz::with('user_quizzes')->whereDate('from', '<=',  Carbon::now()->timezone('Asia/Ashgabat')->addDay(-1))
                        ->whereDate('to', '>=',  Carbon::today()->timezone('Asia/Ashgabat'))->get();
            foreach($quizes as $quiz){
                $quiz_results = UserQuiz::with('quiz')->with(['user' => function($q) use ($current_league){
                    $q->where('league_id', $current_league->id);
                }])->where('quiz_id', $quiz->id)->orderBy('right_count', 'desc')->orderBy('time_spent', 'desc')->take(18)->get();
                for($i=0; $i < count($quiz_results); $i++){
                    $existing_win = Win::where('userquiz_id', $quiz_results[$i]->id)->first();
                    if($existing_win == null){
                        Win::create([
                            'userquiz_id'   => $quiz_results[$i]->id,
                            'place'         => $i + 1,
                            'league_id'     => $current_league->id,
                            'type'          => 'daily',
                            'user_id'       => $quiz_results[$i]->user_id,
                            'earned_xp'     => $quiz_results[$i]->actual_xp,
                            'on_time_completion' => 0
                        ]);
                        $user = User::find($quiz_results[$i]->user_id);
                        $user->median_xp = ($user->median_xp + $quiz_results[$i]->actual_xp)/2;
                        $league = League::orderBy('from', 'asc')->where('from', '<=', $user->median_xp)->where('to', '>=', $user->median_xp)->first();


                        if($league){
                            $user->league_id = $league->id;
                        }
                        $user->save();
                    }
                }
            }

            $wins = Win::with('user')->with('userquiz')->where('league_id', $current_league->id)
                        ->whereDate('created_at', '<=',  Carbon::now()->timezone('Asia/Ashgabat')->addDay(-1))
                        ->whereDate('created_at', '>=',  Carbon::now()->timezone('Asia/Ashgabat')->addDay(-8))
                        ->groupBy('user_id')->selectRaw('sum(earned_xp) as sum, user_id')->orderBy('sum', 'desc')->take(18)->get();

            for($i =0; $i<count($wins); $i++){
                Win::create([
                    'userquiz_id'   => null,
                    'place'         => $i + 1,
                    'league_id'     => $current_league->id,
                    'type'          => 'weekly',
                    'user_id'       => $wins[$i]->user_id,
                    'earned_xp'     => $wins[$i]->earned_xp,
                    'on_time_completion' => 1
                ]);
                $notification_model = Notification::where('type', 'place')->where('value', (string)$i+1)->first();
                $notification_body = [
                    'title' => $notification_model->title,
                    'body' => $notification_model->title
                ];
                $data = [
                    'id'    => $notification_model->id,
                    'title' => $notification_model->title,
                    'body'  => $notification_model->body,
                    'image' => $notification_model->image
                ];
                $notification_sender->send($wins[$i]->user->fcm_token, $notification_body, $data);
            }
        }
        return Command::SUCCESS;
    }
}
