<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Industrial Box Container - 500L',
                'short_description' => 'Kontainer plastik berkualitas tinggi untuk kebutuhan industri',
                'description' => 'Kontainer industrial dengan kapasitas 500 liter, terbuat dari bahan plastik berkualitas tinggi yang tahan lama dan efisien. Cocok untuk berbagai kebutuhan industri manufaktur dan logistik.',
                'price' => 2500000,
                'cost' => 1800000,
                'stock' => 50,
                'category' => 'Industrial Products',
                'sku' => 'IND-500-001',
                'is_active' => true,
            ],
            [
                'name' => 'Premium Service Package',
                'short_description' => 'Paket layanan premium terpadu untuk bisnis Anda',
                'description' => 'Paket layanan komprehensif yang mencakup konsultasi, setup, dan dukungan teknis untuk memastikan bisnis Anda berjalan lancar dan efisien.',
                'price' => 5000000,
                'cost' => 3000000,
                'stock' => 20,
                'category' => 'Custom Solutions',
                'sku' => 'SVC-PRE-001',
                'is_active' => true,
            ],
            [
                'name' => 'Plastic Consumer Kit',
                'short_description' => 'Paket lengkap produk plastik untuk kebutuhan konsumen',
                'description' => 'Paket produk plastik consumer-friendly yang dirancang untuk kenyamanan penggunaan sehari-hari dengan kualitas premium.',
                'price' => 350000,
                'cost' => 200000,
                'stock' => 150,
                'category' => 'Consumer Products',
                'sku' => 'CON-KIT-001',
                'is_active' => true,
            ],
            [
                'name' => 'Equipment Rental - 1 Month',
                'short_description' => 'Sewa peralatan produksi untuk jangka pendek',
                'description' => 'Layanan rental peralatan produksi modern dengan maintenance penuh dan dukungan teknis selama periode sewa 1 bulan.',
                'price' => 8000000,
                'cost' => 5000000,
                'stock' => 5,
                'category' => 'Equipment',
                'sku' => 'EQP-RNT-001',
                'is_active' => true,
            ],
            [
                'name' => 'Standard Supply Bundle',
                'short_description' => 'Bundel lengkap perlengkapan standar untuk produksi',
                'description' => 'Paket lengkap perlengkapan dengan spesifikasi standar industri, dirancang untuk memenuhi kebutuhan standar produksi.',
                'price' => 1500000,
                'cost' => 950000,
                'stock' => 75,
                'category' => 'Industrial Products',
                'sku' => 'STD-SUP-001',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
