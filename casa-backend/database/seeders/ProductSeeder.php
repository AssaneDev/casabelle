<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Sérum Vitamine C Éclat', 'price' => 299, 'compare_price' => 389, 'is_featured' => true, 'is_new' => true, 'category' => 'Sérums', 'brand' => 'The Ordinary'],
            ['name' => 'Crème Hydratante SPF 30', 'price' => 189, 'compare_price' => null, 'is_featured' => true, 'is_new' => false, 'category' => 'Crèmes Hydratantes', 'brand' => 'La Roche-Posay'],
            ['name' => 'Fond de Teint Satin', 'price' => 450, 'compare_price' => 520, 'is_featured' => true, 'is_new' => true, 'category' => 'Fond de Teint', 'brand' => 'NARS'],
            ['name' => 'Hydratant Corps Mangue', 'price' => 220, 'compare_price' => null, 'is_featured' => false, 'is_new' => true, 'category' => 'Hydratants Corps', 'brand' => 'Sol de Janeiro'],
            ['name' => 'Shampoing Argan Intense', 'price' => 165, 'compare_price' => 195, 'is_featured' => false, 'is_new' => false, 'category' => 'Shampoings', 'brand' => 'Moroccan Oil'],
            ['name' => 'Rouge à Lèvres Velours', 'price' => 330, 'compare_price' => null, 'is_featured' => true, 'is_new' => false, 'category' => 'Lèvres', 'brand' => 'Charlotte Tilbury'],
            ['name' => 'Nettoyant Doux Céramides', 'price' => 145, 'compare_price' => null, 'is_featured' => false, 'is_new' => false, 'category' => 'Nettoyants', 'brand' => 'CeraVe'],
            ['name' => 'Mascara Volume Extrême', 'price' => 280, 'compare_price' => 320, 'is_featured' => true, 'is_new' => true, 'category' => 'Yeux', 'brand' => 'Fenty Beauty'],
            ['name' => 'Huile Sèche Corps', 'price' => 195, 'compare_price' => null, 'is_featured' => false, 'is_new' => false, 'category' => 'Huiles', 'brand' => 'Sol de Janeiro'],
            ['name' => 'Eau de Parfum Rose Oud', 'price' => 890, 'compare_price' => 1050, 'is_featured' => true, 'is_new' => false, 'category' => 'Eau de Parfum', 'brand' => 'Charlotte Tilbury'],
            ['name' => 'SPF 50+ Invisible Visage', 'price' => 210, 'compare_price' => null, 'is_featured' => false, 'is_new' => true, 'category' => 'SPF Visage', 'brand' => 'La Roche-Posay'],
            ['name' => 'Masque Acide Hyaluronique', 'price' => 99, 'compare_price' => null, 'is_featured' => false, 'is_new' => false, 'category' => 'Masques', 'brand' => 'The Ordinary'],
        ];

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->first();
            $brand = Brand::where('name', $data['brand'])->first();

            if (!$category || !$brand) continue;

            $slug = Str::slug($data['name']);
            if (Product::where('slug', $slug)->exists()) continue;

            $product = Product::create([
                'name' => $data['name'],
                'slug' => $slug,
                'short_description' => 'Un soin essentiel pour sublimer votre beauté.',
                'description' => '<p>Ce produit de haute qualité a été formulé avec des ingrédients soigneusement sélectionnés pour offrir des résultats visibles dès les premières utilisations.</p>',
                'price' => $data['price'],
                'compare_price' => $data['compare_price'],
                'sku' => 'SKU-' . strtoupper(Str::random(8)),
                'stock_quantity' => rand(10, 100),
                'is_active' => true,
                'is_featured' => $data['is_featured'],
                'is_new' => $data['is_new'],
                'category_id' => $category->id,
                'brand_id' => $brand->id,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'url' => "https://picsum.photos/seed/{$product->id}/600/600",
                'alt' => $product->name,
                'position' => 1,
                'is_primary' => true,
            ]);
        }
    }
}
