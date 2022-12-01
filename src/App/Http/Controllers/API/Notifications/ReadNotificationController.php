<?php

namespace App\Http\Controllers\API\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\EmptyResource;
use Domain\Users\Models\UserNotification;
use Illuminate\Http\Request;

class ReadNotificationController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/notifications/read/{id}",
     *     summary="Notifications",
     *     tags={"Notifications"},
     *      security={
     *          {"bearerAuth": {}}
     *     },
     *      @OA\Parameter(
     *         description="Parameter with mutliple examples",
     *         in="path",
     *         name="id",
     *         required=true,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="int", value="1", summary="id"),
     *     ),
     *      @OA\Parameter(
     *         description="Localization",
     *         in="header",
     *         name="X-Localization",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="ru", value="ru", summary="Russian"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *     @OA\Parameter(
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
     *      @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */
    public function read($id, Request $request){
        $user = $request->user();
        $user_notification = UserNotification::where('user_id', $user->id)->where('notification_id', $id)->first();
        $user_notification->is_read = 1;
        $user_notification->save();
        $user_not_read_notification = UserNotification::where('user_id', $user->id)->where('is_read', 0)->first();
        if($user_not_read_notification == null){
            $user->has_new_notifications = 0;
            $user->save();
        }
        return EmptyResource::make($request)->additional(['success' => true]);
    }
}
