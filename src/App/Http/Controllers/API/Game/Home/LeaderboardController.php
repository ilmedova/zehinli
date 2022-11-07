<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Auth\UserResource;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function leaders(Request $request){
        $leaders = User::where('league_id', $request->league_id)->orderBy('total_xp', 'desc');
        if($request->last_item_id){
            switch($request->data){
                case 'previous':
                    $leaders = $leaders->where('total_xp', '<=', $request->last_item_id);
                case 'next':
                    $leaders = $leaders->where('total_xp', '>=', $request->last_item_id);
            }
        }
        return UserResource::collection($leaders->paginate($request->per_page));
    }
}
