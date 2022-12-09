<?php

namespace Mahri\Chattle\app\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function chat(Request $request){
        dd($request->all());
    }
}
