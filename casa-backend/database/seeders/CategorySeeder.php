<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Soin du Visage', 'children' => ['Sérums', 'Crèmes Hydratantes', 'Contour des Yeux', 'Masques', 'Nettoyants']],
            ['name' => 'Maquillage', 'children' => ['Fond de Teint', 'Lèvres', 'Yeux', 'Joues', 'Fixateur']],
            ['name' => 'Corps & Bain', 'children' => ['Hydratants Corps', 'Gommages', 'Huiles', 'Bain & Douche']],
            ['name' => 'Cheveux', 'children' => ['Shampoings', 'Après-Shampoings', 'Masques Capillaires', 'Huiles Capillaires']],
            ['name' => 'Parfums', 'children' => ['Eau de Parfum', 'Eau de Toilette', 'Coffrets']],
            ['name' => 'Solaire', 'children' => ['SPF Visage', 'SPF Corps', 'Après-Soleil']],
        ];

        foreach ($categories as $position => $data) {
            $parent = Category::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                ['name' => $data['name'], 'is_active' => true, 'position' => $position + 1]
            );

            foreach ($data['children'] as $childPosition => $childName) {
                Category::updateOrCreate(
                    ['slug' => Str::slug($childName)],
                    ['name' => $childName, 'parent_id' => $parent->id, 'is_active' => true, 'position' => $childPosition + 1]
                );
            }
        }
    }
}
