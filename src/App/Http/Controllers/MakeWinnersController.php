<?php

namespace App\Http\Controllers;

use App\Http\Resources\API\NotificationResource;
use Carbon\Carbon;
use Domain\Leagues\Models\League;
use Domain\Notifications\Models\Notification;
use Domain\Quizes\Models\Quiz;
use Domain\Quizes\Models\QuizCoin;
use Domain\Users\Models\User;
use Domain\Users\Models\UserQuiz;
use Domain\Wins\Models\Win;
use Illuminate\Http\Request;
use Services\FCM\FcmNotification;
use Services\OTP\SMS;

class MakeWinnersController extends Controller
{
    public function dailyWinners(Request $request){
        $leagues = League::get();
        $notification_sender = new FcmNotification();
        foreach($leagues as $current_league){
            $quizes = Quiz::with('user_quizzes')->whereDate('from', '<=',  Carbon::now()->timezone('Asia/Ashgabat')->addDay(-1))
                        ->whereDate('to', '>=',  Carbon::today()->timezone('Asia/Ashgabat'))->get();
            foreach($quizes as $quiz){
                $quiz_results = UserQuiz::with('quiz')->with(['user' => function($q) use ($current_league){
                    $q->where('league_id', $current_league->id);
                }])->where('quiz_id', $quiz->id)->orderBy('right_count', 'desc')->orderBy('time_spent', 'desc')->take(18)->get();
                //return $quiz_results[0]->quiz->id;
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
                    if($user->fcm_token){
                        $notification_sender->send($user->fcm_token, $notification_body, $data);
                    }

                    // if($i > 0 && $i < 4){
                    //     $sms_sender->sendOtpSMS('Sizi utush bilen gutlayaryn! Siz Zehinli basleshikde ' . $i+1 . '-nji yere mynasyp boldunyz! Bayragynyzy almak uchin biz bilen habarlashyn!');
                    // }
                }
            }
        }
        return 'ok';
    }

    public function weeklyWinners(){
        $leagues = League::get();
        foreach($leagues as $league){
            $wins = Win::with('userquiz')->where('league_id', $league->id)->whereDate('created_at', '<',  Carbon::now()->addDay(-1))
                            ->whereDate('created_at', '>',  Carbon::now()->addDay(-8))
                            ->groupBy('user_id')->selectRaw('sum(earned_xp) as sum, user_id')
                            ->orderBy('sum', 'desc')->get();
            dd($wins);
        }
        return 'ok';
    }

    public function sendBulk(){
        $user = User::where('phone', '2553499')->first();
        $notification = new FcmNotification();
        $notification_body = [
            'title' => 'Hello!',
            'body' => 'Hello world!'
        ];
        $notification_model = Notification::where('type', 'place')->first();
        $notification_array = [
            'id'    => $notification_model->id,
            'title' => $notification_model->title,
            'body'  => $notification_model->body,
            'image' => $notification_model->image
        ];
        $notification->send($user->fcm_token, $notification_body, $notification_array);

        return $user;
    }
}
