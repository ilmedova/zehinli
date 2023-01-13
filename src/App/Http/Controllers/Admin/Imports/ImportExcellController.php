<?php

namespace App\Http\Controllers\Admin\Imports;

use App\Http\Controllers\Controller;
use App\Imports\QuestionsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportExcellController extends Controller
{
    public function __invoke(Request $request){
        Excel::import(new QuestionsImport, $request->file('file')->store('files'));
        return 'ok';
    }
}
