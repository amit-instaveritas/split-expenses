<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\Group;
use App\Models\User;
use App\Services\MemberService;

class ExpensePolicy
{
    public function __construct(protected MemberService $memberService) {}

    public function viewAny(User $user, Group $group): bool
    {
        return $group->hasMember($user->id);
    }

    public function view(User $user, Expense $expense): bool
    {
        return $expense->group->hasMember($user->id);
    }

    public function create(User $user, Group $group): bool
    {
        return $this->memberService->canPerformAction($group->id, $user->id, 'add_expense');
    }

    public function update(User $user, Expense $expense): bool
    {
        if ($expense->paid_by !== $user->id && !$expense->group->isAdmin($user->id)) {
            return false;
        }

        return $this->memberService->canPerformAction($expense->group_id, $user->id, 'edit_expense');
    }

    public function delete(User $user, Expense $expense): bool
    {
        if ($expense->paid_by !== $user->id && !$expense->group->isAdmin($user->id)) {
            return false;
        }

        return $this->memberService->canPerformAction($expense->group_id, $user->id, 'delete_expense');
    }
}
