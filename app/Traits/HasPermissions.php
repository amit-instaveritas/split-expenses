<?php

namespace App\Traits;

use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Database\Eloquent\Model;

trait HasPermissions
{
    /**
     * Check if user is a member of a group
     */
    protected function isMemberOfGroup(Model|int $user, Group|int $group): bool
    {
        $userId = $user instanceof Model ? $user->id : $user;
        $groupId = $group instanceof Group ? $group->id : $group;

        return GroupMember::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->exists();
    }

    /**
     * Check if user is an admin of a group
     */
    protected function isGroupAdmin(Model|int $user, Group|int $group): bool
    {
        $userId = $user instanceof Model ? $user->id : $user;
        $groupId = $group instanceof Group ? $group->id : $group;

        return GroupMember::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->where('role', 'admin')
            ->exists();
    }

    /**
     * Get group member record
     */
    protected function getGroupMember(Model|int $user, Group|int $group): ?GroupMember
    {
        $userId = $user instanceof Model ? $user->id : $user;
        $groupId = $group instanceof Group ? $group->id : $group;

        return GroupMember::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->first();
    }

    /**
     * Check if user can perform an action in a group
     */
    protected function canPerformAction(
        Model|int $user,
        Group|int $group,
        string $action
    ): bool {
        $member = $this->getGroupMember($user, $group);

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
