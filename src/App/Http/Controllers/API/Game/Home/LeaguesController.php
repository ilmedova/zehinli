<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\LeagueResource;
use Domain\Leagues\Models\League;
use Illuminate\Http\Request;

class LeaguesController extends Controller
{
    public function leagues(Request $request){
        $leagues = League::get();
        return LeagueResource::collection($leagues)->additional(['success' => true]);
    }
}
