<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $expense = [
            ['name' => 'Makanan & Minuman', 'icon' => 'utensils', 'color' => '#f97316'],
            ['name' => 'Transportasi', 'icon' => 'car', 'color' => '#3b82f6'],
            ['name' => 'Belanja', 'icon' => 'shopping-bag', 'color' => '#ec4899'],
            ['name' => 'Tagihan & Utilitas', 'icon' => 'receipt', 'color' => '#ef4444'],
            ['name' => 'Hiburan', 'icon' => 'film', 'color' => '#8b5cf6'],
            ['name' => 'Kesehatan', 'icon' => 'heart-pulse', 'color' => '#14b8a6'],
            ['name' => 'Pendidikan', 'icon' => 'book', 'color' => '#0ea5e9'],
            ['name' => 'Lainnya', 'icon' => 'ellipsis', 'color' => '#64748b'],
        ];

        $income = [
            ['name' => 'Gaji', 'icon' => 'wallet', 'color' => '#22c55e'],
            ['name' => 'Bonus', 'icon' => 'gift', 'color' => '#84cc16'],
            ['name' => 'Investasi', 'icon' => 'trending-up', 'color' => '#10b981'],
            ['name' => 'Penjualan', 'icon' => 'tag', 'color' => '#06b6d4'],
            ['name' => 'Lainnya', 'icon' => 'ellipsis', 'color' => '#64748b'],
        ];

        foreach ($expense as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name'], 'type' => 'expense', 'is_default' => true, 'user_id' => null],
                ['icon' => $cat['icon'], 'color' => $cat['color']]
            );
        }

        foreach ($income as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name'], 'type' => 'income', 'is_default' => true, 'user_id' => null],
                ['icon' => $cat['icon'], 'color' => $cat['color']]
            );
        }
    }
}
