<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'title' => 'Чистка лица',
                'description' => 'Глубокая чистка лица с использованием профессиональных косметических средств.',
                'price' => 800.00,
            ],
            [
                'title' => 'Массаж лица',
                'description' => 'Расслабляющий массаж лица для улучшения тонуса кожи и кровообращения.',
                'price' => 600.00,
            ],
            [
                'title' => 'Пилинг',
                'description' => 'Химический пилинг для омоложения кожи и устранения пигментации.',
                'price' => 1000.00,
            ],
            [
                'title' => 'Микротоковая терапия',
                'description' => 'Процедура для подтяжки лица и улучшения состояния кожи с помощью микротоков.',
                'price' => 1200.00,
            ],
            [
                'title' => 'Брови и ресницы',
                'description' => 'Коррекция формы, окрашивание бровей и ресниц.',
                'price' => 500.00,
            ],
        ]);
    }
}
