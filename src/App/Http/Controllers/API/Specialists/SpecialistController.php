<?php

namespace App\Http\Controllers\API\Specialists;

use App\Http\Controllers\Controller;
use Domain\Bonuses\Models\CategoryEvent;
use Domain\Specialists\Models\Specialist;
use Domain\Specialists\Models\UserSpecialist;
use Illuminate\Http\Request;

class SpecialistController extends Controller
{
     /**
     * @OA\Get(
     *     path="/api/specialists/categories",
     *     summary="Get categories with enable and disable list",
     *     tags = {"Specialistis"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\Parameter(
     *         description="Localization",
     *         in="header",
     *         name="X-Localization",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="ru", value="ru", summary="Russian"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *    @OA\Parameter(
     *         description="Device",
     *         in="header",
     *         name="X-device",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     *    @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
     */
    public function index(Request $request){

        $game_tours = 2;
        $user = $request->user();
        $category_events = CategoryEvent::where('specialist', true)->pluck('id');

        $user_specialists = UserSpecialist::where('user_id', $user->id)->whereIn('category_event_id',$category_events)->get();

        foreach($user_specialists as $key => $user_specialist){

            $result_of_user_specialist = count($user_specialist->user_specialist_questions->where('is_correct', true));
            if($result_of_user_specialist==10) $game_tours+=1;

        }

        $cat_events = CategoryEvent::get();
        $full_tours_count=count($cat_events)*5;
        $check_game_tour=0;
        $result = [];
        foreach($cat_events as $event){

            $tours = [];
            $tour_counter= 0;
            $data['category_event_id'] = $event->id;
            while($tour_counter<5){
                $tour_counter++;
                $check_game_tour++;

                if($check_game_tour<=$game_tours) $tour['status'] = true;
                else $tour['status'] = false;
                $tour['tour']=$check_game_tour;

                array_push($tours, $tour);
            }
            $data['tours'] = $tours;
            array_push($result, $data);
        }
        return $result;

    }
}
