<?php

namespace App\Imports;

use Domain;
use Domain\Questions\Models\Category;
use Domain\Questions\Models\Question;
use Domain\Questions\Models\Variant;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;

class QuestionsImport implements OnEachRow
{
    /**
     * @param array $row
     *
     * @return Question|null
     */
    public function onRow(Row $row)
    {
        app()->setLocale('tk');

        $category = Category::where('name', (string)$row[2])->first();
        if($category == null){
            $category = Category::create([
                'name'  => (string)$row[2]
            ]);
        }

        $question = Question::create([
            'index'     => (integer)$row[1],
            'xp'        => (integer)$row[13],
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

        if((integer)$row[14] == 1){
            $variant1->is_correct = true;
            $variant1->save();
        }
        if((integer)$row[14] == 2){
            $variant2->is_correct = true;
            $variant2->save();
        }
        if((integer)$row[14] == 3){
            $variant3->is_correct = true;
            $variant3->save();
        }
        if((integer)$row[14] == 4){
            $variant4->is_correct = true;
            $variant4->save();
        }
    }
}
