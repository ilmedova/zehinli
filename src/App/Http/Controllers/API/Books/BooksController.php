<?php

namespace App\Http\Controllers\API\Books;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Books\BookResource;
use App\Http\Resources\ErrorResource;
use Domain\Books\Models\Book;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/books",
     *     summary="Get list of books",
     *     tags = {"Books"},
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
     *         description="category_id",
     *         in="query",
     *         name="category_id",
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
     *         description="book_id",
     *         in="query",
     *         name="book_id",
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
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */
    public function books(Request $request){
        if($request->book_id){
            $book = Book::find($request->book_id);
            if($book){
                return BookResource::make($book)->additional(['success' => true]);
            }
            else{
                $error['error_code'] = "404";
                $error['message'] = "NOT_FOUND";
                return ErrorResource::make($error);
            }
        }
        $books  = Book::where('bookcategory_id', $request->category_id)->orderBy('id', 'asc')->select(['id', 'name', 'image'])->paginate($request->per_page ?? 10);
        return BookResource::collection($books)->additional(['success' => true]);
    }
}
