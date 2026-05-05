<?php

namespace Database\Seeders;

//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Категории расходов (expense)
        $expenseCategories = [
            'Продукты',
            'Транспорт',
            'Коммунальные платежи',
            'Развлечения',
            'Одежда и обувь',
            'Здоровье',
            'Кафе и рестораны',
            'Связь и интернет',
            'Образование',
            'Подарки',
            'Дом и ремонт',
            'Красота и уход',
            'Спорт и хобби',
            'Животные',
            'Непредвиденные расходы',
        ];

        foreach ($expenseCategories as $name) {
            Category::updateOrCreate(
                [
                    'name' => $name,
                    'type' => 'expense',
                ],
                [
                    'parent_id' => null,
                    'group_id' => null,
                    'user_id' => null,
                ]
            );
        }

        // Категории доходов (income)
        $incomeCategories = [
            'Зарплата',
            'Фриланс',
            'Подарки',
            'Возврат долгов',
            'Бизнес',
            'Проценты по вкладам',
            'Кэшбэк',
            'Другое',
        ];

        foreach ($incomeCategories as $name) {
            Category::updateOrCreate(
                [
                    'name' => $name,
                    'type' => 'income',
                ],
                [
                    'parent_id' => null,
                    'group_id' => null,
                    'user_id' => null,
                ]
            );
        }
    }
}
