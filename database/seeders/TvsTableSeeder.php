<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class TvsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tvs')->insert([

            ['brand'=> 'LG', 'model' => '937MG8' ],
            ['brand'=> 'SAMSUNG', 'model' => 'LR456PF' ],
        ]);
    }
}
