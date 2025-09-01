<?php

namespace Database\Seeders;

use App\Models\Provider;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            [
                'name' => 'TechSolutions',
                'short_description' => 'Комплексные ИТ-решения для бизнеса',
                'description' => 'Компания TechSolutions специализируется на разработке корпоративных информационных систем, создании веб-приложений и мобильных приложений. Наша команда состоит из опытных разработчиков, аналитиков и проектных менеджеров.',
                'logo' => 'logos/techsolutions.png',
                'phone' => '+7 (495) 123-45-67',
                'email' => 'info@techsolutions.ru',
                'website' => 'https://techsolutions.ru',
                'address' => 'г. Москва, ул. Тверская, 1',
                'category' => 'ИТ-услуги'
            ],
            [
                'name' => 'Digital Marketing Pro',
                'short_description' => 'Эффективные решения в digital-маркетинге',
                'description' => 'Digital Marketing Pro - агентство полного цикла, специализирующееся на продвижении бизнеса в интернете. Мы предлагаем услуги по SEO-оптимизации, контекстной рекламе, SMM и аналитике.',
                'logo' => 'logos/digital-marketing-pro.png',
                'phone' => '+7 (495) 234-56-78',
                'email' => 'hello@dmpro.ru',
                'website' => 'https://dmpro.ru',
                'address' => 'г. Санкт-Петербург, Невский пр., 25',
                'category' => 'Маркетинг и реклама'
            ],
            [
                'name' => 'Business Consulting Group',
                'short_description' => 'Стратегический консалтинг для развития бизнеса',
                'description' => 'Business Consulting Group оказывает консультационные услуги по стратегическому планированию, операционной эффективности и управлению изменениями. Помогаем компаниям достигать целей и повышать прибыльность.',
                'logo' => 'logos/bcg.png',
                'phone' => '+7 (495) 345-67-89',
                'email' => 'contact@bcg-rus.com',
                'website' => 'https://bcg-rus.com',
                'address' => 'г. Москва, ул. Арбат, 10',
                'category' => 'Бизнес-консалтинг'
            ],
            [
                'name' => 'Creative Design Studio',
                'short_description' => 'Креативные дизайнерские решения',
                'description' => 'Creative Design Studio создает уникальные дизайнерские решения для брендов. Наши услуги включают создание логотипов, фирменного стиля, упаковки и веб-дизайна.',
                'logo' => 'logos/creative-design.png',
                'phone' => '+7 (495) 456-78-90',
                'email' => 'studio@creative-design.ru',
                'website' => 'https://creative-design.ru',
                'address' => 'г. Екатеринбург, ул. Ленина, 50',
                'category' => 'Дизайн'
            ],
            [
                'name' => 'EduTech Academy',
                'short_description' => 'Современные образовательные технологии',
                'description' => 'EduTech Academy разрабатывает и проводит корпоративные программы обучения, онлайн-курсы и тренинги. Используем современные методики и технологии для эффективного обучения.',
                'logo' => 'logos/edutech.png',
                'phone' => '+7 (495) 567-89-01',
                'email' => 'info@edutech-academy.ru',
                'website' => 'https://edutech-academy.ru',
                'address' => 'г. Новосибирск, ул. Красный пр., 15',
                'category' => 'Образование'
            ],
            [
                'name' => 'FinConsult',
                'short_description' => 'Профессиональные финансовые услуги',
                'description' => 'FinConsult предоставляет полный спектр финансовых услуг: ведение бухгалтерского учета, аудит, налоговое планирование и консультирование. Работаем с компаниями любого размера.',
                'logo' => 'logos/finconsult.png',
                'phone' => '+7 (495) 678-90-12',
                'email' => 'office@finconsult.ru',
                'website' => 'https://finconsult.ru',
                'address' => 'г. Казань, ул. Баумана, 30',
                'category' => 'Финансовые услуги'
            ],
            [
                'name' => 'WebDev Solutions',
                'short_description' => 'Профессиональная веб-разработка',
                'description' => 'WebDev Solutions специализируется на создании высококачественных веб-сайтов и веб-приложений. Используем современные технологии и следуем лучшим практикам разработки.',
                'logo' => 'logos/webdev.png',
                'phone' => '+7 (495) 789-01-23',
                'email' => 'dev@webdev-solutions.ru',
                'website' => 'https://webdev-solutions.ru',
                'address' => 'г. Краснодар, ул. Красная, 100',
                'category' => 'ИТ-услуги'
            ],
            [
                'name' => 'Brand Architects',
                'short_description' => 'Архитектура успешных брендов',
                'description' => 'Brand Architects создает сильные бренды, которые выделяются на рынке. Наши услуги включают стратегию бренда, нейминг, создание фирменного стиля и позиционирование.',
                'logo' => 'logos/brand-architects.png',
                'phone' => '+7 (495) 890-12-34',
                'email' => 'brand@architects.ru',
                'website' => 'https://brand-architects.ru',
                'address' => 'г. Ростов-на-Дону, пр. Ворошиловский, 25',
                'category' => 'Маркетинг и реклама'
            ]
        ];

        foreach ($providers as $providerData) {
            $category = Category::where('name', $providerData['category'])->first();
            
            if ($category) {
                Provider::create([
                    'name' => $providerData['name'],
                    'slug' => Str::slug($providerData['name']),
                    'short_description' => $providerData['short_description'],
                    'description' => $providerData['description'],
                    'logo' => $providerData['logo'],
                    'phone' => $providerData['phone'],
                    'email' => $providerData['email'],
                    'website' => $providerData['website'],
                    'address' => $providerData['address'],
                    'category_id' => $category->id,
                    'is_active' => true,
                ]);
            }
        }
    }
}
