<?php

namespace App\Exceptions;

use App\Exceptions\Application\ApplicationException;
use App\Exceptions\Application\ErrorMessages;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        ApplicationException::class
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    // /**
    //  * @param $request
    //  * @param Throwable $e
    //  * @return HttpResponse|JsonResponse|Response
    //  * @throws Throwable
    //  */
    // public function render($request, Throwable $e): JsonResponse|Response
    // {
    //     if ($e instanceof ModelNotFoundException) {
    //         return response()->json(ErrorMessages::MODEL_NOT_FOUND, 404);
    //     }

    //     if($e instanceof ValidationException and request()->expectsJson()){
    //         return response([
    //             'success'   => false,
    //             'data'      => [
    //                 'message'   => $e->getMessage(),
    //                 'error'    => $e->validator->getMessageBag(),
    //                 'category' => $e->category
    //             ]
    //         ], Response::HTTP_UNPROCESSABLE_ENTITY);
    //     }

    //     if ($e instanceof ApplicationException) {
    //         $bag = [
    //             'error'    => $e->error,
    //             'message'  => $e->message,
    //             'category' => $e->category
    //         ];

    //         if (!empty($e->data)) {
    //             $bag = array_merge($bag, ['data' => $e->data]);
    //         }

    //         $response = [
    //             'success' => false,
    //             'data' => $bag
    //         ];

    //         return response()->json($response, $e->code);
    //     }

    //     return parent::render($request, $e);
    // }
}
