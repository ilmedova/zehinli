<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use Domain\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{


    /**
     * @OA\Post(
     *     path="/api/auth/register",
     *     summary="Creates new user with provided data",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="name",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="surname",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     type="string"
     *                 ),
     *                 example={"name": "Jessica", "surname": "Smith", "phone": 2553499}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             oneOf={
     *                 @OA\Schema(
     *                      schema="Result",
     *                      title="Sample result",
     * 	                    @OA\Property(
     * 		                    property="id",
     * 		                    type="integer"
     * 	                    ),
     * 	                    @OA\Property(
     * 		                    property="name",
     * 		                    type="string"
     * 	                    ),
     *                      @OA\Property(
     * 		                    property="surname",
     * 		                    type="string"
     * 	                    ),
     *                      @OA\Property(
     * 		                    property="phone",
     * 		                    type="string"
     * 	                    ),
     *                      @OA\Property(
     * 		                    property="email",
     * 		                    type="string"
     * 	                    )
     *                 ),
     *                 @OA\Schema(type="boolean")
     *             },
     *             @OA\Examples(example="result", value={"success": true}, summary="An result object."),
     *             @OA\Examples(example="bool", value=false, summary="A boolean value."),
     *         )
     *     )
     * )
    */


    public function register(RegisterRequest $request){
        $user = new User();
        $data = $request->only($user->getFillable());
        $user->fill($data);
        $user->save();
        return UserResource::make($user);
    }

}
