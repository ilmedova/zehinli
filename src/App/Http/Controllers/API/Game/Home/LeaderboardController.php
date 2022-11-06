<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function leaders(Request $request){
        $leaders = User::where('league_id', $request->league_id)->orderBy('total_xp', 'desc')->get();

    }
}
