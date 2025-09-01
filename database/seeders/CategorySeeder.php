<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'ИТ-услуги',
                'description' => 'Разработка программного обеспечения, веб-разработка, системное администрирование'
            ],
            [
                'name' => 'Маркетинг и реклама',
                'description' => 'Цифровой маркетинг, SMM, контекстная реклама, брендинг'
            ],
            [
                'name' => 'Бизнес-консалтинг',
                'description' => 'Стратегическое планирование, финансовый консалтинг, управленческий консалтинг'
            ],
            [
                'name' => 'Дизайн',
                'description' => 'Графический дизайн, UI/UX дизайн, промышленный дизайн'
            ],
            [
                'name' => 'Образование',
                'description' => 'Корпоративное обучение, онлайн-курсы, тренинги'
            ],
            [
                'name' => 'Финансовые услуги',
                'description' => 'Бухгалтерские услуги, аудит, налоговое консультирование'
            ]
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }
    }
}
