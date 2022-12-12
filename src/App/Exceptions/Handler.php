<?php

namespace App\Exceptions;

use App\Exceptions\Application\ApplicationException;
use App\Exceptions\Application\ErrorMessages;
use App\Http\Resources\ErrorResource;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Symfony\Component\HttpFoundation\Response;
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

    // protected function invalidJson($request, ValidationException $exception)
    // {

    // }

    public function render($request, Throwable $e): HttpResponse|JsonResponse|Response
    {
        if ($e instanceof ModelNotFoundException) {
            $error = ErrorMessages::MODEL_NOT_FOUND;
            return ErrorResource::make($error);
        }

        if ($e instanceof ApplicationException) {
            $bag = [
                'error_code' => strtoupper($e->error_code),
                'message'    => $e->message
            ];
            return ErrorResource::make($bag);
        }

        if ($e instanceof ValidationException){
            return response()->json([
                'success' => false,
                'data' => [
                    'error_code' => $e->status,
                    'message' => $e->getMessage()
                ]
            ], $e->status);
        }

        if ($e instanceof AuthenticationException){
            $error = ErrorMessages::UNAUTHENTICATED;
            return ErrorResource::make($error);
        }

        return parent::render($request, $e);
    }

}
