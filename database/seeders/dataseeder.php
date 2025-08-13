<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class dataseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('data')-> insert([
            'nama' => 'Alabasta',
            'umur' => '50',
            'jabatan' => 'ketua',
            'total_gaji' => '5000000',
            'created_at' => now(),
            'updated_at' => now(),
        ]);  
    }
}
