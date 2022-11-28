<?php

namespace App\Http\Controllers\API\Account;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Auth\UserResource;
use Domain\Notifications\Models\Notification;
use Illuminate\Http\Request;
use Services\FCM\FcmNotification;

class GetAccountController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/account",
     *     summary="Get the authorized user",
     *     tags = {"Account"},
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
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */

    public function account(Request $request){
        $user = $request->user();


        // $notification = new FcmNotification();
        // $notification_body = [
        //     'title' => 'Hello!',
        //     'body' => 'Hello world!'
        // ];
        // $notification_model = Notification::where('type', 'place')->first();
        // $notification_array = [
        //     'id'    => $notification_model->id,
        //     'title' => $notification_model->title,
        //     'body'  => $notification_model->body,
        //     'image' => $notification_model->image
        // ];
        // $notification->send($user->fcm_token, $notification_body, $notification_array);


        return UserResource::make($user);
    }
}
