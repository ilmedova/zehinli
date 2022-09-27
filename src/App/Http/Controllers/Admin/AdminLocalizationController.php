<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AdminLocalizationController extends Controller
{
    public function setLocale(Request $request){
        if($request->lang = 'ru'){
            App::setLocale('ru');
        }
        elseif($request->lang == 'tk'){
            App::setLocale('tk');
        }
        App::setLocale('en');
        return redirect()->back();
    }
}
