<?php

namespace Database\Seeders;

use Domain\Leagues\Models\League;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeagueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        League::create([
            'name'      => 'Low',
            'from'      => 1,
            'to'        => 50,
            'index_1'   => 2,
            'index_2'   => 2,
            'index_3'   => 2,
            'index_4'   => 2,
            'index_5'   => 2,
            'default'   => 1
        ]);
    }
}
