<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * @OA\Get(
     *     path="/api/user",
     *     summary="Get the authorized user",
     *     tags = {"User"},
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
     *         @OA\Examples(example="en", value="en", summary="English"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */
    public function index()
    {
        return view('index');
    }
}
