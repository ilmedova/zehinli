<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MyEvent;

class TestController extends Controller
{
    public function test(Request $request){
        event(new MyEvent($request->text));
        return 'ok';
    }
}
