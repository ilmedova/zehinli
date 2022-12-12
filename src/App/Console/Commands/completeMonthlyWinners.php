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
            $wins = Win::with('user')->with('userquiz')->where('league_id', $current_league->id)->whereMonth('created_at', '<=',  Carbon::now()
                        ->month)->whereMonth('created_at', '>=',  Carbon::now()->month)->groupBy('user_id')
                        ->selectRaw('sum(earned_xp) as sum, user_id')->orderBy('sum', 'desc')->take(18)->get();
            for($i=0; $i<count($wins); $i++){
                Win::create([
                    'userquiz_id'   => null,
                    'place'         => $i + 1,
                    'league_id'     => $league->id,
                    'type'          => 'monthly',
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
