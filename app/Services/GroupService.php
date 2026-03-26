<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Group;
use App\Models\User;
use App\Repositories\Contracts\GroupRepositoryInterface;
use Illuminate\Support\Collection;

class GroupService
{
    public function __construct(
        protected GroupRepositoryInterface $groupRepository,
        protected MemberService $memberService
    ) {}

    /**
     * Get all groups for a user
     */
    public function getUserGroups(int $userId): Collection
    {
        return $this->groupRepository->findByUser($userId);
    }

    /**
     * Get a specific group
     */
    public function getGroup(int $groupId): ?Group
    {
        return $this->groupRepository->find($groupId);
    }

    /**
     * Create a new group
     */
    public function createGroup(User $user, array $data): Group
    {
        $group = $this->groupRepository->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'created_by' => $user->id,
            'currency' => $data['currency'] ?? 'USD',
        ]);

        // Add creator as admin
        $this->memberService->addMember($group->id, $user->id, [
            'role' => 'admin',
            'can_add_expense' => true,
            'can_edit_expense' => true,
            'can_delete_expense' => true,
        ]);

        return $group;
    }

    /**
     * Update a group
     */
    public function updateGroup(int $groupId, array $data): Group
    {
        return $this->groupRepository->update($groupId, [
            'name' => $data['name'] ?? null,
            'description' => $data['description'] ?? null,
            'currency' => $data['currency'] ?? null,
        ]);
    }

    /**
     * Delete a group
     */
    public function deleteGroup(int $groupId): bool
    {
        return $this->groupRepository->delete($groupId);
    }

    /**
     * Check if user is member of group
     */
    public function isMember(int $groupId, int $userId): bool
    {
        $group = $this->getGroup($groupId);
        return $group ? $group->hasMember($userId) : false;
    }

    /**
     * Check if user is admin of group
     */
    public function isAdmin(int $groupId, int $userId): bool
    {
        $group = $this->getGroup($groupId);
        return $group ? $group->isAdmin($userId) : false;
    }

    /**
     * Get inactive members (haven't paid any expenses)
     */
    public function getInactiveMembers(int $groupId): Collection
    {
        $group = $this->getGroup($groupId);

        if (!$group) {
            return collect([]);
        }

        // Get all members who have NOT paid any expenses
        $inactiveMembers = $group->members->filter(function ($member) use ($groupId) {
            $paidCount = Expense::where('group_id', $groupId)
                ->where('paid_by', $member->id)
                ->whereNull('deleted_at')
                ->count();

            return $paidCount === 0;
        });

        return $inactiveMembers;
    }

    /**
     * Get active members (have paid at least one expense)
     */
    public function getActiveMembers(int $groupId): Collection
    {
        $group = $this->getGroup($groupId);

        if (!$group) {
            return collect([]);
        }

        $activeMembers = $group->members->filter(function ($member) use ($groupId) {
            $paidCount = Expense::where('group_id', $groupId)
                ->where('paid_by', $member->id)
                ->whereNull('deleted_at')
                ->count();

            return $paidCount > 0;
        });

        return $activeMembers;
    }

    /**
     * Get member activity summary
     */
    public function getMemberActivitySummary(int $groupId, int $memberId): array
    {
        $group = $this->getGroup($groupId);
        $member = User::find($memberId);

        if (!$group || !$member || !$this->isMember($groupId, $memberId)) {
            return [];
        }

        $expensesPaid = Expense::where('group_id', $groupId)
            ->where('paid_by', $memberId)
            ->whereNull('deleted_at')
            ->sum('amount');

        $splitAmount = \App\Models\ExpenseSplit::whereHas('expense', function ($q) use ($groupId) {
            $q->where('group_id', $groupId)->whereNull('deleted_at');
        })
            ->where('user_id', $memberId)
            ->sum('share_amount');

        $settlementsPaid = \App\Models\Settlement::where('group_id', $groupId)
            ->where('payer_id', $memberId)
            ->sum('amount');

        $inactiveMembers = $this->getInactiveMembers($groupId);

        return [
            'user_id' => $memberId,
            'name' => $member->name,
            'email' => $member->email,
            'expenses_paid' => (float) $expensesPaid,
            'share_amount' => (float) $splitAmount,
            'settlements_paid' => (float) $settlementsPaid,
            'net_balance' => (float) ($expensesPaid - $splitAmount),
            'is_inactive' => $inactiveMembers->contains($memberId),
        ];
    }
}
