<?php

namespace App\Exceptions\Application;

use Illuminate\Http\Response;

class ErrorMessages
{
    public const INTERNAL_SERVER_ERROR = [
        'error'    => 'UNEXPECTED_EXCEPTION',
        'message'  => 'unexpected exception',
        'code'     => Response::HTTP_INTERNAL_SERVER_ERROR,
        'category' => 'server'
    ];

    public const MODEL_NOT_FOUND = [
        'error'    => 'MODEL_NOT_FOUND',
        'message'  => 'Model not found',
        'code'     => Response::HTTP_NOT_FOUND,
        'category' => 'server'
    ];

    // AUTH
    public const UNAUTHORIZED = [
        'error'    => 'UNAUTHORIZED',
        'message'  => 'Unauthorized action',
        'code'     => Response::HTTP_UNAUTHORIZED,
        'category' => 'auth'
    ];

    public const USER_NOT_FOUND = [
        'error'    => 'USER_NOT_FOUND',
        'message'  => 'User not found in db',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'auth'
    ];

    public const USER_BLOCKED = [
        'error'    => 'USER_BLOCKED',
        'message'  => 'User is blocked',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'auth'
    ];

    public const INVALID_CREDENTIALS = [
        'error'    => 'INVALID_CREDENTIALS',
        'message'  => 'Credentials mismatch',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'auth'
    ];

    public const INVALID_OTP = [
        'error'    => 'INVALID_OTP',
        'message'  => 'Invalid one time password',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'auth'
    ];

    public const PHONE_NOT_UNIQUE = [
        'error'    => 'PHONE_NOT_UNIQUE',
        'message'  => 'User phone already exists',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'auth'
    ];

    public const TOO_MANY_REQUESTS = [
        'error'    => 'TOO_MANY_REQUESTS',
        'message'  => 'Rate limit',
        'code'     => Response::HTTP_TOO_MANY_REQUESTS,
        'category' => 'sms'
    ];

    //JWT
    public const USER_NOT_DEFINED = [
        'error'    => 'USER_NOT_DEFINED',
        'message'  => 'User not defined',
        'code'     => Response::HTTP_FORBIDDEN,
        'category' => 'jwt'
    ];

    public const TOKEN_EXPIRED = [
        'error'    => 'TOKEN_EXPIRED',
        'message'  => 'token is expired',
        'code'     => Response::HTTP_FORBIDDEN,
        'category' => 'jwt'
    ];

    public const TOKEN_INVALID = [
        'error'    => 'TOKEN_INVALID',
        'message'  => 'Invalid token',
        'code'     => Response::HTTP_FORBIDDEN,
        'category' => 'jwt'
    ];

    public const JWT_EXCEPTION = [
        'error'    => 'TOKEN_INVALID',
        'message'  => 'Invalid token',
        'code'     => Response::HTTP_FORBIDDEN,
        'category' => 'jwt'
    ];

    // CART AND STOCK
    public const NOT_ENOUGH_STOCK = [
        'error'    => 'NOT_ENOUGH_STOCK',
        'message'  => 'Not enough stock in warehouse',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'stock'
    ];

    public const MISSING_STOCK = [
        'error'    => 'MISSING_STOCK',
        'message'  => 'Missing stock record',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'stock'
    ];

    public const CART_LINE_ID_MISMATCH = [
        'error'    => 'CART_LINE_ID_MISMATCH',
        'message'  => 'Cart line not exists',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'cart'
    ];

    public const CART_ALREADY_COMPLETED = [
        'error'    => 'CART_ALREADY_COMPLETED',
        'message'  => 'Cart already completed',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'cart'
    ];

    public const CART_EMPTY = [
        'error'    => 'CART_EMPTY',
        'message'  => 'No items added to cart',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'cart'
    ];

    public const ORDER_INVALID_STATUS = [
        'error'    => 'ORDER_INVALID_STATUS',
        'message'  => 'Order status is not acceptable status',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'pick'
    ];

    public const ORDER_ALREADY_ACCEPTED = [
        'error'    => 'ORDER_ALREADY_ACCEPTED',
        'message'  => 'Pick process already accepted',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'pick'
    ];

    public const ORDER_ALREADY_READY = [
        'error'    => 'ORDER_ALREADY_READY',
        'message'  => 'Pick process already ready',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'pick'
    ];

    public const ORDER_ALREADY_STARTED = [
        'error'    => 'ORDER_ALREADY_STARTED',
        'message'  => 'Pick process already started',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'pick'
    ];

    public const ORDER_ALREADY_COMPLETED = [
        'error'    => 'ORDER_ALREADY_COMPLETED',
        'message'  => 'Pick process already completed',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'pick'
    ];

    public const ORDER_ALREADY_CANCELLED = [
        'error'    => 'ORDER_ALREADY_CANCELLED',
        'message'  => 'Pick process already cancelled',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'pick'
    ];

    // RIDE
    public const RIDE_INVALID_STATUS = [
        'error'    => 'RIDE_INVALID_STATUS',
        'message'  => 'Order status is not acceptable status',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'ride'
    ];

    public const RIDE_ALREADY_STARTED = [
        'error'    => 'RIDE_ALREADY_STARTED',
        'message'  => 'Ride process already started',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'ride'
    ];

    public const RIDE_ALREADY_COMPLETED = [
        'error'    => 'RIDE_ALREADY_COMPLETED',
        'message'  => 'Ride process already completed',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'ride'
    ];

    // ADDRESS
    public const ADDRESS_EXCEPTION = [
        'error'    => 'ADDRESS_EXCEPTION',
        'message'  => 'Address is not assigned',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'address'
    ];

    public const ADDRESS_INVALID = [
        'error'    => 'ADDRESS_INVALID',
        'message'  => 'Address is not assigned',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'address'
    ];

    // SHIFT
    public const SHIFT_EXCEPTION = [
        'error'    => 'SHIFT_EXCEPTION',
        'message'  => 'Shift exception',
        'code'     => Response::HTTP_NOT_ACCEPTABLE,
        'category' => 'shift'
    ];
}
