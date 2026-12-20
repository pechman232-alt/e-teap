<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FinanceCategory;
use App\Models\FinancePaymentMethod;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $incomeCategories = [
            ['name' => 'Salary', 'icon' => 'wallet', 'color' => '#16A34A'],
            ['name' => 'Business', 'icon' => 'briefcase', 'color' => '#2563EB'],
            ['name' => 'Freelance', 'icon' => 'laptop', 'color' => '#7C3AED'],
            ['name' => 'Gift', 'icon' => 'gift', 'color' => '#EC4899'],
            ['name' => 'Other', 'icon' => 'circle-ellipsis', 'color' => '#64748B'],
        ];

        $expenseCategories = [
            ['name' => 'Food & Drinks', 'icon' => 'utensils', 'color' => '#F97316'],
            ['name' => 'Transportation', 'icon' => 'car', 'color' => '#0EA5E9'],
            ['name' => 'Shopping', 'icon' => 'shopping-bag', 'color' => '#A855F7'],
            ['name' => 'Bills & Utilities', 'icon' => 'receipt', 'color' => '#64748B'],
            ['name' => 'Family', 'icon' => 'users', 'color' => '#EC4899'],
            ['name' => 'Wedding', 'icon' => 'heart', 'color' => '#E11D48'],
            ['name' => 'Healthcare', 'icon' => 'heart-pulse', 'color' => '#DC2626'],
            ['name' => 'Entertainment', 'icon' => 'clapperboard', 'color' => '#8B5CF6'],
            ['name' => 'Education', 'icon' => 'graduation-cap', 'color' => '#2563EB'],
            ['name' => 'Other', 'icon' => 'circle-ellipsis', 'color' => '#64748B'],
        ];

        $paymentMethods = [
            ['name' => 'Cash', 'type' => 'cash', 'icon' => 'banknote'],
            ['name' => 'ABA Bank', 'type' => 'bank', 'icon' => 'landmark'],
            ['name' => 'ACLEDA Bank', 'type' => 'bank', 'icon' => 'landmark'],
            ['name' => 'Wing', 'type' => 'mobile', 'icon' => 'smartphone'],
            ['name' => 'Other Bank', 'type' => 'bank', 'icon' => 'credit-card'],
        ];

        foreach ($users as $user) {

            foreach ($incomeCategories as $category) {
                FinanceCategory::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'name' => $category['name'],
                        'type' => 'income',
                    ],
                    [
                        'icon' => $category['icon'],
                        'color' => $category['color'],
                        'is_default' => true,
                        'is_active' => true,
                    ]
                );
            }

            foreach ($expenseCategories as $category) {
                FinanceCategory::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'name' => $category['name'],
                        'type' => 'expense',
                    ],
                    [
                        'icon' => $category['icon'],
                        'color' => $category['color'],
                        'is_default' => true,
                        'is_active' => true,
                    ]
                );
            }

            foreach ($paymentMethods as $method) {
                FinancePaymentMethod::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'name' => $method['name'],
                    ],
                    [
                        'type' => $method['type'],
                        'icon' => $method['icon'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
