<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pemrograman',
                'slug' => 'pemrograman',
                'description' => 'Buku-buku tentang bahasa pemrograman, algoritma, dan logika programming',
                'icon' => 'code',
                'color' => '#3B82F6',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-dev',
                'description' => 'Panduan lengkap membuat website dan aplikasi web modern',
                'icon' => 'globe',
                'color' => '#8B5CF6',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Development',
                'slug' => 'mobile-dev',
                'description' => 'Belajar membuat aplikasi mobile untuk Android dan iOS',
                'icon' => 'smartphone',
                'color' => '#10B981',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'description' => 'Machine Learning, AI, analisis data, dan big data',
                'icon' => 'database',
                'color' => '#F59E0B',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Desain',
                'slug' => 'design',
                'description' => 'UI/UX Design, Graphic Design, dan Desain Produk',
                'icon' => 'palette',
                'color' => '#EC4899',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Bisnis & Marketing',
                'slug' => 'bisnis',
                'description' => 'Strategi bisnis, digital marketing, dan entrepreneurship',
                'icon' => 'briefcase',
                'color' => '#EF4444',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Pengembangan Diri',
                'slug' => 'self-dev',
                'description' => 'Buku motivasi, produktivitas, dan pengembangan karir',
                'icon' => 'user',
                'color' => '#06B6D4',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Lainnya',
                'slug' => 'lainnya',
                'description' => 'Kategori lain yang tidak termasuk dalam kategori di atas',
                'icon' => 'more-horizontal',
                'color' => '#6B7280',
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'description' => $category['description'],
                'icon' => $category['icon'],
                'color' => $category['color'],
                'books_count' => 0,
                'order' => $category['order'],
                'is_active' => $category['is_active'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('✅ Categories seeded successfully!');
    }
}
