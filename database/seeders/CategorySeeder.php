<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Machine Development',
                'description' => 'Single Purpose Machine, Product by Order, dan solusi khusus sesuai kebutuhan industri Anda',
                'is_active' => true,
            ],
            [
                'name' => 'Office Furniture',
                'description' => 'Table, Chair, Cabinet, Mobile File, dan Cupboard berkualitas untuk ruang kerja modern',
                'is_active' => true,
            ],
            [
                'name' => 'Wardrobe - Locker',
                'description' => 'Locker Variant dan sistem penyimpanan aman dengan berbagai pilihan design',
                'is_active' => true,
            ],
            [
                'name' => 'Workshop Equipment',
                'description' => 'Workbench, Tool Cabinet, Vise, Mobile Drawer untuk efisiensi workshop Anda',
                'is_active' => true,
            ],
            [
                'name' => 'Houseware Equipment',
                'description' => 'Cloth Cupboard, Hanging Cabinet, Sliding Rack, Table untuk rumah modern',
                'is_active' => true,
            ],
            [
                'name' => 'Rack - Warehouse',
                'description' => 'Rack Compartment, Rack Pallet, Mobile Rack untuk solusi warehouse optimal',
                'is_active' => true,
            ],
            [
                'name' => 'Public Area',
                'description' => 'Waiting Chair, Round Table, Locker dan furniture publik berkualitas tinggi',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
