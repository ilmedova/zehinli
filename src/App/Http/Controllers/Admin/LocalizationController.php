<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocalizationController extends Controller
{
    public function setLang(Request $request){
        if($request->lang == 'ru'){
            $request->session()->put('locale', $request->lang);
            App::setLocale('ru');
        }
        elseif($request->lang == 'tm'){
            $request->session()->put('locale', $request->lang);
            App::setLocale('tm');
        }
        else{
            $request->session()->put('locale', $request->lang);
            App::setLocale('en');
        }
        return redirect()->back();
    }
}
