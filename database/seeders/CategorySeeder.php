<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['category_id' => 1, 'name' => 'Buzo', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 2, 'name' => 'Remera', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 3, 'name' => 'Pantalón', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 4, 'name' => 'Camisa', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 5, 'name' => 'Short', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 6, 'name' => 'Media', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 7, 'name' => 'Camperas', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 8, 'name' => 'Futbol', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 9, 'name' => 'Basquet', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 10, 'name' => 'Tenis', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 11, 'name' => 'Rugby', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 12, 'name' => 'Gym', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 13, 'name' => 'Urbano', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 14, 'name' => 'Moda', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 15, 'name' => 'Casual', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 16, 'name' => 'Zapatilla', 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 17, 'name' => 'Botin', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
