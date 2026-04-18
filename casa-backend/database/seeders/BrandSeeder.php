<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'The Ordinary', 'description' => 'Formules efficaces, prix accessibles.'],
            ['name' => 'CeraVe', 'description' => 'Soin dermatologique avec céramides.'],
            ['name' => 'La Roche-Posay', 'description' => 'Expertise dermatologique française.'],
            ['name' => 'NARS', 'description' => 'Maquillage audacieux et pigmenté.'],
            ['name' => 'Charlotte Tilbury', 'description' => 'Luxe et glamour à portée de main.'],
            ['name' => 'Fenty Beauty', 'description' => 'Inclusivité et diversité des teintes.'],
            ['name' => 'Sol de Janeiro', 'description' => 'Corps inspiré par le Brésil.'],
            ['name' => 'Moroccan Oil', 'description' => 'Huile d\'argan pour cheveux sublimés.'],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => Str::slug($brand['name'])],
                ['name' => $brand['name'], 'description' => $brand['description'], 'is_active' => true]
            );
        }
    }
}
