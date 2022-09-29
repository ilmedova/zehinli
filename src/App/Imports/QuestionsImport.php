<?php

namespace App\Imports;

use Domain;
use Domain\Questions\Models\Category;
use Domain\Questions\Models\Question;
use Domain\Questions\Models\Variant;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class QuestionsImport implements OnEachRow
{
    /**
     * @param array $row
     *
     * @return Question|null
     */
    public function onRow(Row $row)
    {
        $drawing = new Drawing();
        $category = Category::where('name', (string)$row[2])->first();
        if($category == null){
            $category = Category::create([
                'name'  => (string)$row[2]
            ]);
        }

        $question = Question::create([
            'index'     => (integer)$row[1],
            'xp'        => 0,
            'text'      => (string)$row[3],
            'category_id'   => $category->id,
            'type'          => 'simple'
        ]);

        $variant1 = Variant::create([
            'question_id'   => $question->id,
            'text'          => (string)$row[4],
            'type'          => 'simple',
            'is_correct'    => false
        ]);

        $variant2 = Variant::create([
            'question_id'   => $question->id,
            'text'          => (string)$row[5],
            'type'          => 'simple',
            'is_correct'    => false
        ]);

        $variant3 = Variant::create([
            'question_id'   => $question->id,
            'text'          => (string)$row[6],
            'type'          => 'simple',
            'is_correct'    => false
        ]);

        $variant4 = Variant::create([
            'question_id'   => $question->id,
            'text'          => (string)$row[7],
            'type'          => 'simple',
            'is_correct'    => false
        ]);

        if((integer)$row[8] == 1){
            $variant1->is_correct = true;
            $variant1->save();
        }
        if((integer)$row[8] == 2){
            $variant2->is_correct = true;
            $variant2->save();
        }
        if((integer)$row[8] == 3){
            $variant3->is_correct = true;
            $variant3->save();
        }
        if((integer)$row[8] == 4){
            $variant4->is_correct = true;
            $variant4->save();
        }
    }
}
