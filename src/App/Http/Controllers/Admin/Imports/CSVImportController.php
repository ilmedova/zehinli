<?php

namespace App\Http\Controllers\Admin\Imports;

use App\Http\Controllers\Controller;
use Domain\Questions\Models\Category;
use Domain\Questions\Models\Question;
use Domain\Questions\Models\Variant;
use Illuminate\Http\Request;

class CSVImportController extends Controller
{
    public function __invoke(Request $request)
    {
        $file = $request->file;
        $delimeter = $request->delimeter;
        $contents = file_get_contents($file);
        $data = str_getcsv($contents, "\n");
        $array_items = [];
        $imported_items = [];
        foreach($data as $item){
            $item = str_replace('"', "'", $item);
            $row = explode($delimeter,$item);

            app()->setLocale('tk');

            $category = Category::where('name', 'LIKE', '%' . (string)$row[2] . '%')->first();
            if($category == null){
                $category = Category::create([
                    'name'  => (string)$row[2]
                ]);
            }

            $question = Question::create([
                'index'     => (int)$row[1],
                'xp'        => (int)$row[13],
                'text'      => (string)$row[3],
                'category_id'   => $category->id,
                'type'          => 'simple'
            ]);

            $variant1 = Variant::create([
                'question_id'   => $question->id,
                'text'          => (string)$row[5],
                'type'          => 'simple',
                'is_correct'    => false
            ]);


            $variant2 = Variant::create([
                'question_id'   => $question->id,
                'text'          => (string)$row[7],
                'type'          => 'simple',
                'is_correct'    => false
            ]);

            $variant3 = Variant::create([
                'question_id'   => $question->id,
                'text'          => (string)$row[9],
                'type'          => 'simple',
                'is_correct'    => false
            ]);

            $variant4 = Variant::create([
                'question_id'   => $question->id,
                'text'          => (string)$row[11],
                'type'          => 'simple',
                'is_correct'    => false
            ]);

            app()->setLocale('ru');

            $question->text = (string)$row[4];
            $question->save();

            $variant1->text = (string)$row[6];
            $variant1->save();

            $variant2->text = (string)$row[8];
            $variant2->save();

            $variant3->text = (string)$row[10];
            $variant3->save();

            $variant4->text = (string)$row[12];
            $variant4->save();

            if((int)$row[14] == 1){
                $variant1->is_correct = true;
                $variant1->save();
            }
            if((int)$row[14] == 2){
                $variant2->is_correct = true;
                $variant2->save();
            }
            if((int)$row[14] == 3){
                $variant3->is_correct = true;
                $variant3->save();
            }
            if((int)$row[14] == 4){
                $variant4->is_correct = true;
                $variant4->save();
            }
        }
        return 'ok';
    }
}
