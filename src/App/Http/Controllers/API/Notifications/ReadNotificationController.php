<?php

namespace App\Http\Controllers\API\Notifications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReadNotificationController extends Controller
{
    public function read(Request $request){
        $user = $request->user();
        //$user_notification;
    }
}
