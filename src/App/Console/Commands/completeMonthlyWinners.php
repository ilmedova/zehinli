<?php

namespace App\Console\Commands;

use Domain\Leagues\Models\League;
use Domain\Users\Models\User;
use Domain\Wins\Models\Win;
use Illuminate\Console\Command;

class completeMonthlyWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'winners-make:monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make monthly winners';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $leagues = League::get();
        foreach($leagues as $league){
            $users = User::where('league_id', $league_id)->orderBy('total_xp', 'desc')->take(18)->get();
            for($i=0; $i<count($users); $i++){
                Win::create([
                    'userquiz_id'   => null,
                    'place'         => $i + 1,
                    'league_id'     => $league->id,
                    'type'          => 'monthly',
                    'user_id'       => $users[$i]->id,
                    'earned_xp'     => $users[$i]->total_xp,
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
                $notification_sender->send($users[$i]->fcm_token, $notification_body, $data);
            }
        }
        return Command::SUCCESS;
    }
}
