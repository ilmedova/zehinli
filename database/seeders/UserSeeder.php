<?php

namespace Database\Seeders;

use Domain\Users\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name'      => 'Mahri',
            'surname'   => 'Ilmedova',
            'email'     => 'ilmedovamahri@gmail.com',
            'phone'     => '2553499',
            'password'  => Hash::make('Mahri001!')
        ]);

        User::create([
            'name'      => 'Kerim',
            'surname'   => 'Amansaryyev',
            'email'     => 'keamansaryyev@gmail.com',
            'phone'     => '5561.83',
            'password'  => Hash::make('kerimaaaaaa')
        ]);
    }
}
