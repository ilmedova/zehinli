<?php

namespace Database\Seeders;

use Domain\Quotes\Models\Author;
use Domain\Quotes\Models\Quote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $author = new Author([
            'name'  => 'Albert Einstein'
        ]);
        $author->save();

        Quote::create([
            'text'      => 'The true sign of intelligence is not knowledge, but imagination',
            'author_id' => $author->id
        ]);
    }
}
