<?php

namespace Database\Seeders;

use Domain\Ranks\Models\Rank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Rank::create([
            'name'      => 'starter',
            'badge'     => '/img/starter.png',
            'threshold' => 1000,
            'default'   => 1
        ]);
    }
}
