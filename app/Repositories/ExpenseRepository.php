<?php

namespace App\Repositories;

use App\Models\Expense;
use App\Models\ExpenseSplit;
use App\Repositories\Contracts\ExpenseRepositoryInterface;
use Illuminate\Support\Collection;

class ExpenseRepository implements ExpenseRepositoryInterface
{
    public function find(int $id): ?Expense
    {
        return Expense::find($id);
    }

    public function findByGroup(int $groupId): Collection
    {
        return Expense::where('group_id', $groupId)->get();
    }

    public function create(array $data): Expense
    {
        return Expense::create($data);
    }

    public function update(int $id, array $data): Expense
    {
        $expense = $this->find($id);
        $expense->update($data);
        return $expense;
    }

    public function delete(int $id): bool
    {
        $expense = $this->find($id);
        return $expense ? $expense->delete() : false;
    }

    public function addSplits(int $expenseId, array $splits): void
    {
        foreach ($splits as $split) {
            ExpenseSplit::create([
                'expense_id' => $expenseId,
                'user_id' => $split['user_id'],
                'share_amount' => $split['share_amount'],
            ]);
        }
    }
}
