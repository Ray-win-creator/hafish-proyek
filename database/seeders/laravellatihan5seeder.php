<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class laravellatihan5seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('laravellatihan5s')-> insert([
               'name' => 'Susanto',
               'email' => 'susanto@example.com',
               'password' => bcrypt('password'),
           ]);
    }
}
