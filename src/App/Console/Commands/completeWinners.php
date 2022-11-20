<?php

namespace App\Console\Commands;

use Domain\Leagues\Models\League;
use Domain\Notifications\Models\Notification;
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
    protected $signature = 'winners-daily:finish';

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
        $quiz_results = UserQuiz::with('user')->whereDate('created_at', Carbon::now()->addDay(-1))
                        ->orderBy('right_count', 'desc')->orderBy('time_spent', 'desc')->take(15)->get();
        $notification_sender = new FcmNotification();
        $sms_sender = new SMS();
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
                'title' => 'Siz utdunyz!',
                'body' => 'Utushynyz bilen gutlayarys!'
            ];
            $notification = Notification::first();
            $notification_sender->send($user->fcm_token, $notification_body, $data);
            $sms_sender->sendOtpSMS('Sizi utush bilen gutlayaryn! Siz Zehinli basleshikde ' . $i+1 . '-nji(y) yere mynasyp boldunyz!');
        }

        return Command::SUCCESS;
    }
}
