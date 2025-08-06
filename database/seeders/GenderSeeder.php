<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genders')->insert([
            [
                'gender_id' => 1,
                'name' => 'Hombre',
                'abbreviation' => 'H',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'gender_id' => 2,
                'name' => 'Mujer',
                'abbreviation' => 'M',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'gender_id' => 3,
                'name' => 'Niño',
                'abbreviation' => 'N',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'gender_id' => 4,
                'name' => 'Unisex',
                'abbreviation' => 'U',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
