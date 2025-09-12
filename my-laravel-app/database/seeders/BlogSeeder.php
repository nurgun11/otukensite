<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

class BlogSeeder extends Seeder
{
    public function run()
    {
        // Создаем категории для блога (проверяем существование)
        $techCategory = Category::firstOrCreate(
            ['slug' => 'tehnologii'],
            [
                'name' => 'Технологии',
                'description' => 'Статьи о технологиях и программировании'
            ]
        );

        $lifestyleCategory = Category::firstOrCreate(
            ['slug' => 'obraz-zhizni'],
            [
                'name' => 'Образ жизни',
                'description' => 'Статьи об образе жизни и здоровье'
            ]
        );

        $businessCategory = Category::firstOrCreate(
            ['slug' => 'biznes'],
            [
                'name' => 'Бизнес',
                'description' => 'Статьи о бизнесе и предпринимательстве'
            ]
        );

        // Создаем теги
        $laravelTag = Tag::firstOrCreate(['slug' => 'laravel'], ['name' => 'Laravel']);
        $phpTag = Tag::firstOrCreate(['slug' => 'php'], ['name' => 'PHP']);
        $webTag = Tag::firstOrCreate(['slug' => 'veb-razrabotka'], ['name' => 'Веб-разработка']);
        $healthTag = Tag::firstOrCreate(['slug' => 'zdorove'], ['name' => 'Здоровье']);
        $businessTag = Tag::firstOrCreate(['slug' => 'biznes'], ['name' => 'Бизнес']);

        // Создаем посты (проверяем существование)
        if (Post::where('slug', 'vvedenie-v-laravel-polnoe-rukovodstvo')->doesntExist()) {
            $post1 = Post::create([
                'title' => 'Введение в Laravel: Полное руководство для начинающих',
                'slug' => 'vvedenie-v-laravel-polnoe-rukovodstvo',
                'content' => '<h2>Что такое Laravel?</h2><p>Laravel - это мощный PHP фреймворк для веб-разработки, который делает создание приложений простым и элегантным.</p><h3>Основные преимущества:</h3><ul><li>Простота использования</li><li>Мощная система маршрутизации</li><li>Встроенная аутентификация</li><li>Система миграций</li></ul><p>В этой статье мы рассмотрим основы Laravel и создадим свой первый проект.</p>',
                'excerpt' => 'Изучаем основы Laravel фреймворка для веб-разработки. Полное руководство для начинающих с примерами кода.',
                'status' => 'published',
                'author_id' => 1,
                'category_id' => $techCategory->id
            ]);

            $post1->tags()->attach([$laravelTag->id, $phpTag->id, $webTag->id]);
        }

        if (Post::where('slug', '10-sovetov-dlya-zdorovogo-obraza-zhizni')->doesntExist()) {
            $post2 = Post::create([
                'title' => '10 советов для здорового образа жизни',
                'slug' => '10-sovetov-dlya-zdorovogo-obraza-zhizni',
                'content' => '<h2>Здоровый образ жизни</h2><p>Ведение здорового образа жизни - это не просто мода, а необходимость для современного человека.</p><h3>Основные принципы:</h3><ol><li>Регулярные физические упражнения</li><li>Сбалансированное питание</li><li>Достаточный сон</li><li>Избегание стрессов</li><li>Отказ от вредных привычек</li></ol><p>Следуя этим простым правилам, вы сможете значительно улучшить качество своей жизни.</p>',
                'excerpt' => 'Простые и эффективные советы для поддержания здорового образа жизни. Проверенные методы для улучшения самочувствия.',
                'status' => 'published',
                'author_id' => 2,
                'category_id' => $lifestyleCategory->id
            ]);

            $post2->tags()->attach([$healthTag->id]);
        }

        if (Post::where('slug', 'kak-nachat-svoj-biznes-poshagovoe-rukovodstvo')->doesntExist()) {
            $post3 = Post::create([
                'title' => 'Как начать свой бизнес: Пошаговое руководство',
                'slug' => 'kak-nachat-svoj-biznes-poshagovoe-rukovodstvo',
                'content' => '<h2>Создание собственного бизнеса</h2><p>Начать свой бизнес может каждый, но важно подойти к этому процессу правильно.</p><h3>Этапы создания бизнеса:</h3><ol><li>Идея и планирование</li><li>Исследование рынка</li><li>Создание бизнес-плана</li><li>Регистрация компании</li><li>Поиск финансирования</li><li>Запуск и развитие</li></ol><p>Помните: успех приходит к тем, кто действует!</p>',
                'excerpt' => 'Подробное руководство по созданию собственного бизнеса с нуля. Практические советы и рекомендации для начинающих предпринимателей.',
                'status' => 'published',
                'author_id' => 1,
                'category_id' => $businessCategory->id
            ]);

            $post3->tags()->attach([$businessTag->id]);
        }

        if (Post::where('slug', 'sovremennye-tendencii-v-veb-razrabotke-2024')->doesntExist()) {
            $post4 = Post::create([
                'title' => 'Современные тенденции в веб-разработке 2024',
                'slug' => 'sovremennye-tendencii-v-veb-razrabotke-2024',
                'content' => '<h2>Веб-разработка в 2024 году</h2><p>Мир веб-разработки постоянно развивается. Рассмотрим основные тренды этого года.</p><h3>Ключевые технологии:</h3><ul><li>React 18 и новые возможности</li><li>Vue.js 3 и Composition API</li><li>Laravel 11 и новые функции</li><li>TypeScript как стандарт</li><li>Serverless архитектура</li></ul><p>Оставаться в курсе трендов - залог успеха в веб-разработке.</p>',
                'excerpt' => 'Обзор современных технологий и трендов в веб-разработке. Что нужно знать разработчику в 2024 году.',
                'status' => 'published',
                'author_id' => 2,
                'category_id' => $techCategory->id
            ]);

            $post4->tags()->attach([$webTag->id, $phpTag->id]);
        }
    }
}