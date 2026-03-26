<?php

namespace App\Services;

use App\Models\GroupMember;
use App\Repositories\Contracts\GroupRepositoryInterface;

class MemberService
{
    public function __construct(
        protected GroupRepositoryInterface $groupRepository
    ) {}

    /**
     * Add a member to a group
     */
    public function addMember(int $groupId, int $userId, array $permissions = []): GroupMember
    {
        $this->groupRepository->addMember($groupId, $userId, [
            'role' => $permissions['role'] ?? 'member',
            'can_add_expense' => $permissions['can_add_expense'] ?? true,
            'can_edit_expense' => $permissions['can_edit_expense'] ?? false,
            'can_delete_expense' => $permissions['can_delete_expense'] ?? false,
        ]);

        return GroupMember::where('group_id', $groupId)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Remove a member from a group
     */
    public function removeMember(int $groupId, int $userId): bool
    {
        return $this->groupRepository->removeMember($groupId, $userId);
    }

    /**
     * Update member permissions
     */
    public function updatePermissions(int $groupId, int $userId, array $permissions): GroupMember
    {
        $member = GroupMember::where('group_id', $groupId)
            ->where('user_id', $userId)
            ->firstOrFail();

        $member->update([
            'role' => $permissions['role'] ?? $member->role,
            'can_add_expense' => $permissions['can_add_expense'] ?? $member->can_add_expense,
            'can_edit_expense' => $permissions['can_edit_expense'] ?? $member->can_edit_expense,
            'can_delete_expense' => $permissions['can_delete_expense'] ?? $member->can_delete_expense,
        ]);

        return $member;
    }

    /**
     * Get member record
     */
    public function getMember(int $groupId, int $userId): ?GroupMember
    {
        return GroupMember::where('group_id', $groupId)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Check if member can perform action
     */
    public function canPerformAction(int $groupId, int $userId, string $action): bool
    {
        $member = $this->getMember($groupId, $userId);

        if (!$member) {
            return false;
        }

        if ($member->isAdmin()) {
            return true;
        }

        return match ($action) {
            'add_expense' => $member->canAddExpense(),
            'edit_expense' => $member->canEditExpense(),
            'delete_expense' => $member->canDeleteExpense(),
            default => false,
        };
    }
}
