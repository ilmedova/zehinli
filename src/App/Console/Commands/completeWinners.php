<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Domain\Leagues\Models\League;
use Domain\Notifications\Models\Notification;
use Domain\Quizes\Models\Quiz;
use Domain\Quizes\Models\QuizCoin;
use Domain\Users\Models\User;
use Domain\Users\Models\UserQuiz;
use Domain\Wins\Models\Win;
use Illuminate\Console\Command;
use Services\FCM\FcmNotification;
use Services\OTP\SMS;

class completeWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'winners-make:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make winners of yesterdays quiz';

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

                    $quiz_coin = QuizCoin::where('quiz_id', $quiz_results[$i]->quiz->id)->where('place', $i + 1)->first();

                    Win::create([
                        'userquiz_id'   => $quiz_results[$i]->id,
                        'place'         => $i + 1,
                        'league_id'     => $current_league->id,
                        'type'          => 'daily',
                        'user_id'       => $quiz_results[$i]->user_id,
                        'earned_xp'     => $quiz_results[$i]->actual_xp,
                        'earned_coin_amount'=> $quiz_coin->coin ?? 0,
                        'on_time_completion' => 1
                    ]);
                    $user = User::find($quiz_results[$i]->user_id);
                    $user->median_xp = ($user->median_xp + $quiz_results[$i]->actual_xp)/2;
                    $user->coins += $quiz_coin->coin ?? 0;
                    $league = League::orderBy('from', 'asc')->where('from', '<=', $user->median_xp)->where('to', '>=', $user->median_xp)->first();

                    //check if user fits into any league, if not let him stay on his league
                    if($league){
                        $user->league_id = $league->id;
                    }
                    $user->save();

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
                    $notification_sender->send($user->fcm_token, $notification_body, $data);
                    // if($i > 0 && $i < 4){
                    //     $sms_sender->sendOtpSMS('Sizi utush bilen gutlayaryn! Siz Zehinli basleshikde ' . $i+1 . '-nji yere mynasyp boldunyz! Bayragynyzy almak uchin biz bilen habarlashyn!');
                    // }
                }
            }
        }

        return Command::SUCCESS;
    }
}
