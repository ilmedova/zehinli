<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MyEvent;
use App\Events\NewEvent;

class TestController extends Controller
{
    public function test(Request $request){
        $message = json_encode(['message' => $request->message]);
        event(new MyEvent($message));
        return 'ok';
    }

    public function failed(){
        return view('payment.failed');
    }
}
