<?php

namespace App\Http\Controllers\Api\Coins;

use App\Http\Controllers\Controller;
use Domain\Coins\Models\CoinTransaction;
use Illuminate\Http\Request;
use App\Http\Resources\API\Coins\CoinResource;
use Domain\Coins\Models\CoinCost;
use Domain\Users\Models\User;
use App\Http\Resources\ErrorResource;

class CoinController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/coins",
     *     summary="Get coin price",
     *     tags = {"Coins"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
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
    public function index(){

        return CoinResource::collection(CoinCost::get())->collection;
    }

    /**
     * @OA\Post(
     *     path="/api/coins/generate-coin-transaction",
     *     summary="Creates new coin transaction(xp to coin converter)",
     *     tags={"Coins"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="coin_cost_id",
     *                     type="integer"
     *                 ),
     *                 @OA\Property(
     *                     property="user_id",
     *                     type="integer"
     *                 ),
     *                 @OA\Property(
     *                     property="amount",
     *                     type="integer"
     *                 ),
     *                 example={"coin_cost_id": 1, "user_id": 1, "amount":12}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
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
     * )
    */
    public function generate_coin_transaction(Request $request){

        try{

            $user = User::find($request->user()->id);
            $coin = CoinCost::find($request->coin_cost_id);

            if($coin->is_xp()){
                if($user->total_xp>=$request->amount){

                    CoinTransaction::create([
                        'coin_cost_id'=>$request->coin_cost_id,
                        'user_id'=> request()->user()->id,
                        'amount'=> $request->amount
                    ]);
                    $user->total_xp = $user->total_xp-$request->amount;
                    $user->coins = $coin->value*$request->amount;
                    $user->save();

                    return response()->json([
                        'success' => true,
                        'data' => null
                    ]);
                }
                    return response()->json([
                        'success' => false,
                        'data' => null
                    ]);

            }

        } catch(\Exception $e){
            return ErrorResource::make($e);
        }
    }
}
