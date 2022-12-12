<?php

namespace App\Http\Controllers\API\Account;

use App\Achievements\ImageUploaded;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Account\UploadAvatarRequest;
use App\Http\Resources\API\Auth\UserResource;
use Assada\Achievements\Model\AchievementDetails;
use Assada\Achievements\Model\AchievementProgress;
use Domain\Notifications\Models\Notification;
use Domain\Ranks\Models\Rank;
use Domain\Users\Models\UserNotification;
use Illuminate\Http\Request;
use Services\FCM\FcmNotification;

class UploadAvatarController extends Controller
{
    /**
      * @OA\Post(
    *     path="/api/account/upload-avatar",
    *     tags={"Account"},
    *     security={
    *          {"bearerAuth": {}}
    *      },
    *     summary="Save avatar",
    *     description="Save avatar",
    *     operationId="storeFile",
    *     @OA\MediaType(mediaType="multipart/form-data"),
    *     @OA\Response(
    *         response=200,
    *         description="successful operation",
    *         @OA\MediaType(mediaType="multipart/form-data")
    *     ),
    *     @OA\Response(
    *         response=400,
    *         description="Invalid Credentials",
    *         @OA\MediaType(mediaType="multipart/form-data")
    *     ),
    *     @OA\Response(
    *         response=401,
    *         description="Unauthorized User",
    *         @OA\MediaType(mediaType="multipart/form-data")
    *     ),
    *     @OA\Parameter(
    *         name="accept",
    *         in="header",
    *         description="test",
    *         @OA\Schema(
    *             type="string",
    *             default="multipart/form-data"
    *         )
    *     ),
    *       @OA\RequestBody(
    *           @OA\MediaType(
    *               mediaType="multipart/form-data",
    *               @OA\Schema(
    *                   type="object",
    *                   @OA\Property(
    *                       description="file to upload",
    *                       property="avatar[]",
    *                       type="array",
    *                       @OA\Items(
    *                           type="string",
    *                           format="binary",
    *                       ),
    *                   )
    *               )
    *           )
    *       ),
    * )
    */

    public function uploadAvatar(Request $request){
        $user = $request->user();
        $user->avatar =$request->file('avatar');
        $image_achievement = AchievementDetails::where('name', 'LIKE', '%ImageUploaded%')->first();
        if($image_achievement == null){
            $notification_sender = new FcmNotification();
            $user->unlock(new ImageUploaded());
            $user->total_xp = $user->total_xp + 200;
            $user->rank_progress = $user->rank_progress + 200;
            $rank = Rank::find($user->rank_id);
            if($user->rank_progress >= $rank->threshold){
                $next_rank = Rank::where('order', $rank->order+1)->first();
                $user->rank_id = $next_rank->id;
                $user->rank_progress = $user->rank_progress - $rank->threshold;
            }
            $notification_model = Notification::where('type', 'achievement')->where('value', 'ImageUploaded')->first();
            $notification_body = [
                'title' => $notification_model->title,
                'body' => $notification_model->title
            ];
            $notification_array = [
                'id'    => $notification_model->id,
                'title' => $notification_model->title,
                'body'  => $notification_model->body,
                'image' => $notification_model->image
            ];
            $data = $notification_array;
            $notification_sender->send($user->fcm_token, $notification_body, $data);
            UserNotification::create([
                'user_id' => $user->id,
                'notification_id' => $notification_model->id
            ]);
            $user->has_new_notifications = 1;
        }
        else{
            $image_uploaded_achievement = AchievementProgress::where('achiever_id', $user->id)->where('achievement_id', $image_achievement->id)->first();
            if($image_uploaded_achievement == null){
                $notification_sender = new FcmNotification();
                $user->unlock(new ImageUploaded());
                $user->total_xp = $user->total_xp + 200;
                $user->rank_progress = $user->rank_progress + 200;
                $rank = Rank::find($user->rank_id);
                if($user->rank_progress >= $rank->threshold){
                    $next_rank = Rank::where('order', $rank->order+1)->first();
                    $user->rank_id = $next_rank->id;
                    $user->rank_progress = $user->rank_progress - $rank->threshold;
                }
                $notification_model = Notification::where('type', 'achievement')->where('value', 'ImageUploaded')->first();
                $notification_body = [
                    'title' => $notification_model->title,
                    'body' => $notification_model->title
                ];
                $notification_array = [
                    'id'    => $notification_model->id,
                    'title' => $notification_model->title,
                    'body'  => $notification_model->body,
                    'image' => $notification_model->image
                ];
                $data = $notification_array;
                $notification_sender->send($user->fcm_token, $notification_body, $data);
                UserNotification::create([
                    'user_id' => $user->id,
                    'notification_id' => $notification_model->id
                ]);
                $user->has_new_notifications = 1;
            }
        }
        $user->save();
        return UserResource::make($user);
    }


}
