<?php

namespace App\Http\Controllers\API\Books;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Books\BookResource;
use App\Http\Resources\ErrorResource;
use Domain\Books\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/books/{id}",
     *     summary="Get book details",
     *     tags = {"Books"},
     *     security={
     *          {"bearerAuth": {}}
     *     },
     *     @OA\Parameter(
     *         description="Parameter with mutliple examples",
     *         in="path",
     *         name="id",
     *         required=true,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="int", value="1", summary="id"),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK"
     *     )
     * )
    */
    public function book($id){
        $book = Book::find($id);
        if($book){
            return BookResource::make($book)->additional(['success' => true]);
        }
        $error['error_code'] = "404";
        $error['message'] = "NOT_FOUND";
        return ErrorResource::make($error);
    }
}
