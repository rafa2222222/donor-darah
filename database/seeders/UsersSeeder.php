<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            [
                'nik' => '32123',
                'name' => 'Raffa',
                'email'=>'raffa@gmail.com',
                'password'=>bcrypt('222'),
                'level'=> 'user',
            ],
            [
                'nik' => '32321',
                'name' => 'admin',
                'email'=>'admin@gmail.com',
                'password'=>bcrypt('111'),
                'level'=> 'admin',
            ],
        ];
        DB::table('users')->insert($userData);
    }
}
