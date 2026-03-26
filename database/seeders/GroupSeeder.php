<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use App\Models\GroupMember;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::where('email', 'john@example.com')->first();
        $user2 = User::where('email', 'jane@example.com')->first();
        $user3 = User::where('email', 'bob@example.com')->first();

        $group1 = Group::create([
            'name' => 'Weekend Trip',
            'description' => 'Vacation expenses',
            'created_by' => $user1->id,
            'currency' => 'USD',
        ]);

        // Add members to group 1
        GroupMember::create([
            'group_id' => $group1->id,
            'user_id' => $user1->id,
            'role' => 'admin',
            'can_add_expense' => true,
            'can_edit_expense' => true,
            'can_delete_expense' => true,
            'joined_at' => now(),
        ]);

        GroupMember::create([
            'group_id' => $group1->id,
            'user_id' => $user2->id,
            'role' => 'member',
            'can_add_expense' => true,
            'joined_at' => now(),
        ]);

        GroupMember::create([
            'group_id' => $group1->id,
            'user_id' => $user3->id,
            'role' => 'member',
            'can_add_expense' => true,
            'joined_at' => now(),
        ]);

        $group2 = Group::create([
            'name' => 'Dinner Party',
            'description' => 'Food and drinks',
            'created_by' => $user2->id,
            'currency' => 'USD',
        ]);

        GroupMember::create([
            'group_id' => $group2->id,
            'user_id' => $user2->id,
            'role' => 'admin',
            'can_add_expense' => true,
            'can_edit_expense' => true,
            'can_delete_expense' => true,
            'joined_at' => now(),
        ]);

        GroupMember::create([
            'group_id' => $group2->id,
            'user_id' => $user1->id,
            'role' => 'member',
            'can_add_expense' => true,
            'joined_at' => now(),
        ]);
    }
}
