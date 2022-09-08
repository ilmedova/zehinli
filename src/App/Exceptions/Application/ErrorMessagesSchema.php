<?php

namespace App\Exceptions\Application;

/**
 * @OA\Schema(
 *   schema="UNEXPECTED_EXCEPTION",
 *   @OA\Property(property="error", type="string", example="UNEXPECTED_EXCEPTION"),
 *   @OA\Property(property="message", type="string", example="unexpected exception"),
 *   @OA\Property(property="code", type="integer", example="500", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="server", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="MODEL_NOT_FOUND",
 *   @OA\Property(property="error", type="string", example="MODEL_NOT_FOUND"),
 *   @OA\Property(property="message", type="string", example="Model not found"),
 *   @OA\Property(property="code", type="integer", example="404", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="server", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="UNAUTHORIZED",
 *   @OA\Property(property="error", type="string", example="UNAUTHORIZED"),
 *   @OA\Property(property="message", type="string", example="Unauthenticated."),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="USER_NOT_FOUND",
 *   @OA\Property(property="error", type="string", example="USER_NOT_FOUND"),
 *   @OA\Property(property="message", type="string", example="User not found in db"),
 *   @OA\Property(property="code", type="integer", example="404", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="USER_BLOCKED",
 *   @OA\Property(property="error", type="string", example="USER_BLOCKED"),
 *   @OA\Property(property="message", type="string", example="User is blocked"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="INVALID_OTP",
 *   @OA\Property(property="error", type="string", example="INVALID_OTP"),
 *   @OA\Property(property="message", type="string", example="invalid one time password"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="PHONE_NOT_UNIQUE",
 *   @OA\Property(property="error", type="string", example="PHONE_NOT_UNIQUE"),
 *   @OA\Property(property="message", type="string", example="User phone already exists"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="USER_NOT_DEFINED",
 *   @OA\Property(property="error", type="string", example="USER_NOT_DEFINED"),
 *   @OA\Property(property="message", type="string", example="User not defined"),
 *   @OA\Property(property="code", type="integer", example="403", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="INVALID_CREDENTIALS",
 *   @OA\Property(property="error", type="string", example="INVALID_CREDENTIALS"),
 *   @OA\Property(property="message", type="string", example="Credentials mismatch"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="auth", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="TOKEN_EXPIRED",
 *   @OA\Property(property="error", type="string", example="TOKEN_EXPIRED"),
 *   @OA\Property(property="message", type="string", example="token is expired"),
 *   @OA\Property(property="code", type="integer", example="403", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="jwt", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="TOKEN_INVALID",
 *   @OA\Property(property="error", type="string", example="TOKEN_INVALID"),
 *   @OA\Property(property="message", type="string", example="Invalid token"),
 *   @OA\Property(property="code", type="integer", example="403", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="jwt", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="JWT_EXCEPTION",
 *   @OA\Property(property="error", type="string", example="JWT_EXCEPTION"),
 *   @OA\Property(property="message", type="string", example="Invalid token"),
 *   @OA\Property(property="code", type="integer", example="403", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="jwt", description="Domain category")
 * ),
 * @OA\Schema(
 *   schema="ADDRESS_EXCEPTION",
 *   @OA\Property(property="error", type="string", example="ADDRESS_EXCEPTION"),
 *   @OA\Property(property="message", type="string", example="Address exception"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="address", description="Domain category")
 * ),
 * @OA\Schema(
 *   schema="ADDRESS_INVALID",
 *   @OA\Property(property="error", type="string", example="ADDRESS_INVALID"),
 *   @OA\Property(property="message", type="string", example="Address invalid"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="address", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="CART_ALREADY_COMPLETED",
 *   @OA\Property(property="error", type="string", example="CART_ALREADY_COMPLETED"),
 *   @OA\Property(property="message", type="string", example="Cart already completed"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="cart", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="CART_EMPTY",
 *   @OA\Property(property="error", type="string", example="CART_EMPTY"),
 *   @OA\Property(property="message", type="string", example="No items added to cart"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="cart", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="NOT_ENOUGH_STOCK",
 *   @OA\Property(property="error", type="string", example="NOT_ENOUGH_STOCK"),
 *   @OA\Property(property="message", type="string", example="Not enough stock in warehouse"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="cart", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="MISSING_STOCK",
 *   @OA\Property(property="error", type="string", example="MISSING_STOCK"),
 *   @OA\Property(property="message", type="string", example="Missing stock record"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="cart", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="CART_LINE_ID_MISMATCH",
 *   @OA\Property(property="error", type="string", example="CART_LINE_ID_MISMATCH"),
 *   @OA\Property(property="message", type="string", example="cart line not exists"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="cart", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="PICK_ALREADY_STARTED",
 *   @OA\Property(property="error", type="string", example="PICK_ALREADY_STARTED"),
 *   @OA\Property(property="message", type="string", example="Pick process already completed"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="pick", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="PICK_ALREADY_COMPLETED",
 *   @OA\Property(property="error", type="string", example="PICK_ALREADY_COMPLETED"),
 *   @OA\Property(property="message", type="string", example="Pick process already started"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="pick", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="PICK_INVALID_STATUS",
 *   @OA\Property(property="error", type="string", example="PICK_INVALID_STATUS"),
 *   @OA\Property(property="message", type="string", example="Order status is not acceptable status"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="pick", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="RIDE_ALREADY_COMPLETED",
 *   @OA\Property(property="error", type="string", example="RIDE_ALREADY_COMPLETED"),
 *   @OA\Property(property="message", type="string", example="Ride process already completed"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="ride", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="RIDE_ALREADY_STARTED",
 *   @OA\Property(property="error", type="string", example="RIDE_ALREADY_STARTED"),
 *   @OA\Property(property="message", type="string", example="Ride process already completed"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="ride", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="RIDE_INVALID_STATUS",
 *   @OA\Property(property="error", type="string", example="RIDE_INVALID_STATUS"),
 *   @OA\Property(property="message", type="string", example="Order status is not acceptable status"),
 *   @OA\Property(property="code", type="integer", example="406", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="ride", description="Domain category")
 * )
 * @OA\Schema(
 *   schema="SHIFT_EXCEPTION",
 *   @OA\Property(property="error", type="string", example="SHIFT_EXCEPTION"),
 *   @OA\Property(property="message", type="string", example="Shift exception"),
 *   @OA\Property(property="code", type="integer", example="c", description="HTTP response code"),
 *   @OA\Property(property="category", type="string", example="shift", description="Domain category")
 * )
 */
class ErrorMessagesSchema
{
}
