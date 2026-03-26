<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseSplit;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $group1 = Group::where('name', 'Weekend Trip')->first();
        $group2 = Group::where('name', 'Dinner Party')->first();
        $user1 = User::where('email', 'john@example.com')->first();
        $user2 = User::where('email', 'jane@example.com')->first();
        $user3 = User::where('email', 'bob@example.com')->first();

        // Expenses for group 1
        $expense1 = Expense::create([
            'group_id' => $group1->id,
            'paid_by' => $user1->id,
            'title' => 'Hotel Booking',
            'description' => 'Weekend hotel stay',
            'amount' => 300.00,
            'category' => 'accommodation',
            'date' => now(),
        ]);

        ExpenseSplit::create(['expense_id' => $expense1->id, 'user_id' => $user1->id, 'share_amount' => 100.00]);
        ExpenseSplit::create(['expense_id' => $expense1->id, 'user_id' => $user2->id, 'share_amount' => 100.00]);
        ExpenseSplit::create(['expense_id' => $expense1->id, 'user_id' => $user3->id, 'share_amount' => 100.00]);

        $expense2 = Expense::create([
            'group_id' => $group1->id,
            'paid_by' => $user2->id,
            'title' => 'Gas',
            'description' => 'Car fuel',
            'amount' => 60.00,
            'category' => 'transport',
            'date' => now(),
        ]);

        ExpenseSplit::create(['expense_id' => $expense2->id, 'user_id' => $user1->id, 'share_amount' => 20.00]);
        ExpenseSplit::create(['expense_id' => $expense2->id, 'user_id' => $user2->id, 'share_amount' => 20.00]);
        ExpenseSplit::create(['expense_id' => $expense2->id, 'user_id' => $user3->id, 'share_amount' => 20.00]);

        // Expenses for group 2
        $expense3 = Expense::create([
            'group_id' => $group2->id,
            'paid_by' => $user2->id,
            'title' => 'Dinner',
            'description' => 'Restaurant dinner',
            'amount' => 120.00,
            'category' => 'food',
            'date' => now(),
        ]);

        ExpenseSplit::create(['expense_id' => $expense3->id, 'user_id' => $user2->id, 'share_amount' => 60.00]);
        ExpenseSplit::create(['expense_id' => $expense3->id, 'user_id' => $user1->id, 'share_amount' => 60.00]);
    }
}
