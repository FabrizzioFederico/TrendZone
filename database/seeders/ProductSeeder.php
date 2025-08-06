<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Remera Fashion Cut Line',
                'description' => 'Supernova Tee es un nuevo producto para Hombre de adidas. Te invitamos a ver las imágenes para apreciar más detalles desde diferentes ángulos. Si ya conocés Supernova Tee podés dejar una reseña abajo; siempre nos encanta conocer tu opinión.',
                'price' => 56.99,
                'stock' => 10,
                'size' => 'Large',
                'image' => 'url_de_la_imagen.jpg',
                'created_at' => now(),
                'updated_at' => now(),
                'gender_fk' => 1
            ],
            [
                'name' => 'Camiseta Alternativa Boca Juniors 24/25 (Mujer)',
                'description' => 'Inspirada en las banderas boquenses que flamean en La Bombonera. Creada para mantener cómodos a los hinchas, incorpora tecnología de absorción AEROREADY y está hecha de tejido suave. En la parte posterior del cuello se encuentra la inscripción XENEIZE.',
                'price' => 69.99,
                'stock' => 20,
                'size' => 'Medium',
                'image' => 'url_de_la_imagen.jpg',
                'created_at' => now(),
                'updated_at' => now(),
                'gender_fk' => 2
            ],
            [
                'name' => 'Zapatillas Superstar II',
                'description' => 'Ponételas y conquistá las calles con estilo y seguridad gracias a estas renovadas adidas Superstar II. El diseño icónico de los años 90 se reinventa para la actualidad, con proporciones renovadas y una actitud que lo acompaña. El exterior de cuero suave y el forro de material sintético proporcionan un confort de primera',
                'price' => 189.999,
                'stock' => 10,
                'size' => '43',
                'image' => 'url_de_la_imagen.jpg',
                'created_at' => now(),
                'updated_at' => now(),
                'gender_fk' => 4
            ]
        ]);

        DB::table('products_have_categories')->insert([
            ['product_fk' => 1, 'category_fk' =>2 ],
            ['product_fk' => 2, 'category_fk' =>2 ],
            ['product_fk' => 2, 'category_fk' =>8 ],
            ['product_fk' => 3, 'category_fk' =>16 ],
            ['product_fk' => 3, 'category_fk' =>13 ]
        ]);
    }
}
