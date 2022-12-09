<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MyEvent;
use App\Events\NewEvent;
use App\Http\Resources\API\Game\QuestionResource;
use Domain\Questions\Models\Question;

class TestController extends Controller
{
    public function test(Request $request){
        $message = json_encode(['message' => $request->message]);
        event(new MyEvent($message));
        $request->session()->flash('status', 'Task was successful!');

        return 'ok';
    }

    public function failed(){
        return view('payment.failed');
    }

}
