<?php

namespace App\Http\Controllers\API\Account;

use App\Achievements\ImageUploaded;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Account\UploadAvatarRequest;
use App\Http\Resources\API\Auth\UserResource;
use Illuminate\Http\Request;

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
        $user->avatar =$request->file('avatar');;

        $user->save();
        $image_uploaded_achievement = new ImageUploaded();

        if($image_uploaded_achievement->isLocked()){
            $user->unlock();
            $user->rank_progress = 200;
        }

        return UserResource::make($user);
    }


}
