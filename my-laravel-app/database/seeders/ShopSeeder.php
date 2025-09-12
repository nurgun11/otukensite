<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use App\Models\Product;

class ShopSeeder extends Seeder
{
    public function run()
    {
        // Создаем категории товаров (проверяем существование)
        $electronicsCategory = ProductCategory::firstOrCreate(
            ['slug' => 'elektronika'],
            [
                'name' => 'Электроника',
                'description' => 'Электронные устройства и гаджеты'
            ]
        );

        $booksCategory = ProductCategory::firstOrCreate(
            ['slug' => 'knigi'],
            [
                'name' => 'Книги',
                'description' => 'Книги и учебная литература'
            ]
        );

        $clothingCategory = ProductCategory::firstOrCreate(
            ['slug' => 'odezhda'],
            [
                'name' => 'Одежда',
                'description' => 'Модная одежда и аксессуары'
            ]
        );

        $homeCategory = ProductCategory::firstOrCreate(
            ['slug' => 'dom-i-sad'],
            [
                'name' => 'Дом и сад',
                'description' => 'Товары для дома и сада'
            ]
        );

        // Создаем товары (проверяем существование)
        $products = [
            [
                'name' => 'Смартфон iPhone 15 Pro',
                'slug' => 'smartfon-iphone-15-pro',
                'description' => 'Новейший смартфон от Apple с титановым корпусом, камерой 48 МП и чипом A17 Pro.',
                'price' => 99990.00,
                'sale_price' => 89990.00,
                'sku' => 'IPH15PRO-001',
                'stock_quantity' => 15,
                'category_id' => $electronicsCategory->id
            ],
            [
                'name' => 'Ноутбук MacBook Air M2',
                'slug' => 'noutbuk-macbook-air-m2',
                'description' => 'Легкий и мощный ноутбук с чипом M2, 13-дюймовым дисплеем Liquid Retina.',
                'price' => 119990.00,
                'sku' => 'MBA-M2-001',
                'stock_quantity' => 8,
                'category_id' => $electronicsCategory->id
            ],
            [
                'name' => 'Книга "Laravel: Полное руководство"',
                'slug' => 'kniga-laravel-polnoe-rukovodstvo',
                'description' => 'Подробное руководство по изучению Laravel от основ до продвинутых техник.',
                'price' => 3500.00,
                'sale_price' => 2800.00,
                'sku' => 'BOOK-LARAVEL-001',
                'stock_quantity' => 25,
                'category_id' => $booksCategory->id
            ],
            [
                'name' => 'Футболка "I Love Code"',
                'slug' => 'futbolka-i-love-code',
                'description' => 'Стильная хлопковая футболка с принтом для программистов. 100% хлопок.',
                'price' => 1200.00,
                'sku' => 'TSHIRT-CODE-001',
                'stock_quantity' => 50,
                'category_id' => $clothingCategory->id
            ]
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['sku' => $productData['sku']],
                array_merge($productData, ['status' => 'active'])
            );
        }
    }
}