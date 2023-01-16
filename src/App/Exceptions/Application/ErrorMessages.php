<?php

namespace App\Exceptions\Application;

use Illuminate\Http\Response;

/**
 * @OA\Schema(
 *   schema="UNAUTHENTICATED",
 *   @OA\Property(property="error_code", type="string", example="UNAUTHENTICATED"),
 *   @OA\Property(property="message", type="string", example="Your session is expired because you logged in from another device. If you still want to use this device, you need to re-login.")
 * )
 * @OA\Schema(
 *   schema="NEED_UPDATE",
 *   @OA\Property(property="error_code", type="string", example="NEED_UPDATE"),
 *   @OA\Property(property="message", type="string", example="The new version of the app with important changes is available in the markets, please update the app.")
 * )
 * @OA\Schema(
 *   schema="UNAVAILABLE",
 *   @OA\Property(property="error_code", type="string", example="UNAVAILABLE"),
 *   @OA\Property(property="message", type="string", example="The app is unavailable now, come later, please")
 * )
 * @OA\Schema(
 *   schema="INTERNAL_SERVER_ERROR",
 *   @OA\Property(property="error_code", type="string", example="USER_NOT_FOUND"),
 *   @OA\Property(property="message", type="string", example="User not found in db")
 * )
 *  @OA\Schema(
 *   schema="PAYMENT_REQUIRED",
 *   @OA\Property(property="error_code", type="string", example="PAYMENT_REQUIRED"),
 *   @OA\Property(property="message", type="string", example="Payment required for further action. Subscribe to plan or pay the single bill")
 * )
 */
class ErrorMessages
{
    public const UNAUTHENTICATED = [
        'error_code'    => 'UNAUTHENTICATED',
        'message'       => 'Your session is expired because you logged in from another device. If you still want to use this device, you need to re-login.',
    ];

    public const NEED_UPDATE = [
        'error_code'    => 'NEED_UPDATE',
        'message'       => 'The new version of the app with important changes is available in the markets, please update the app.',
    ];

    public const UNAVAILABLE = [
        'error_code'    => 'UNAVAILABLE',
        'message'       => 'The app is unavailable now, come later, please',
    ];

    public const INTERNAL_SERVER_ERROR = [
        'error_code'    => 'UNEXPECTED_EXCEPTION',
        'message'       => 'unexpected exception'
    ];

    public const PAYMENT_REQUIRED = [
        'error_code'    => 'PAYMENT_REQUIRED',
        'message'       => 'Payment required for further action. Subscribe to plan or pay the single bill'
    ];
}
