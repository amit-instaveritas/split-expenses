<?php

namespace App\Repositories;

use App\Models\Group;
use App\Models\GroupMember;
use App\Repositories\Contracts\GroupRepositoryInterface;
use Illuminate\Support\Collection;

class GroupRepository implements GroupRepositoryInterface
{
    public function find(int $id): ?Group
    {
        return Group::find($id);
    }

    public function findAll(): Collection
    {
        return Group::all();
    }

    public function findByUser(int $userId): Collection
    {
        return Group::whereHas('members', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();
    }

    public function create(array $data): Group
    {
        return Group::create($data);
    }

    public function update(int $id, array $data): Group
    {
        $group = $this->find($id);
        $group->update($data);
        return $group;
    }

    public function delete(int $id): bool
    {
        $group = $this->find($id);
        return $group ? $group->delete() : false;
    }

    public function addMember(int $groupId, int $userId, array $data): void
    {
        GroupMember::create([
            'group_id' => $groupId,
            'user_id' => $userId,
            'role' => $data['role'] ?? 'member',
            'can_add_expense' => $data['can_add_expense'] ?? true,
            'can_edit_expense' => $data['can_edit_expense'] ?? false,
            'can_delete_expense' => $data['can_delete_expense'] ?? false,
            'joined_at' => now(),
        ]);
    }

    public function removeMember(int $groupId, int $userId): bool
    {
        return GroupMember::where('group_id', $groupId)
            ->where('user_id', $userId)
            ->delete() > 0;
    }
}
