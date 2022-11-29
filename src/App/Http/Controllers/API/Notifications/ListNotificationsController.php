<?php

namespace App\Http\Controllers\API\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\NotificationResource;
use App\Http\Resources\API\Notifications\UserNotificationResource;
use Domain\Notifications\Models\Notification;
use Domain\Users\Models\UserNotification;
use Illuminate\Http\Request;

class ListNotificationsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/notifications",
     *     summary="Get list of notifications of the authorized user",
     *     tags = {"Notifications"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\Parameter(
     *         description="page",
     *         in="query",
     *         name="page",
     *         required=false,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *    ),
     *      @OA\Parameter(
     *         description="per_page",
     *         in="query",
     *         name="per_page",
     *         required=false,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *    ),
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
    public function userNotifications(Request $request){
        $user = request()->user();
        $user_notifications = UserNotification::where('user_id', $user->id)->get();
        foreach($user_notifications as $notification){
            $notification->is_read = 1;
            $notification->save();
        }
        $user_notifications = UserNotification::where('user_id', $user->id)->orderBy('created_at', 'desc')->paginate($request->per_page ?? 10);
        return UserNotificationResource::collection($user_notifications)->additional(['success' => true]);
    }
}
