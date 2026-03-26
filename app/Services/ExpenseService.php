<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseSplit;
use App\Repositories\Contracts\ExpenseRepositoryInterface;
use Illuminate\Support\Collection;

class ExpenseService
{
    public function __construct(
        protected ExpenseRepositoryInterface $expenseRepository,
        protected ActivityService $activityService
    ) {}

    /**
     * Get all expenses for a group
     */
    public function getGroupExpenses(int $groupId): Collection
    {
        return $this->expenseRepository->findByGroup($groupId);
    }

    /**
     * Get a specific expense
     */
    public function getExpense(int $expenseId): ?Expense
    {
        return $this->expenseRepository->find($expenseId);
    }

    /**
     * Create a new expense with splits
     */
    public function createExpense(int $groupId, int $paidById, array $data): Expense
    {
        $expense = $this->expenseRepository->create([
            'group_id' => $groupId,
            'paid_by' => $paidById,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'amount' => $data['amount'],
            'category' => $data['category'] ?? null,
            'date' => $data['date'] ?? now(),
        ]);

        // Add splits
        if (isset($data['splits']) && is_array($data['splits'])) {
            $this->createSplits($expense->id, $data['splits']);
        }

        // Log activity
        $this->activityService->logActivity($groupId, $paidById, 'expense_created', 'Expense', $expense->id, "Created expense: {$expense->title}");

        return $expense;
    }

    /**
     * Update an expense
     */
    public function updateExpense(int $expenseId, array $data): Expense
    {
        $expense = $this->expenseRepository->update($expenseId, [
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'amount' => $data['amount'] ?? null,
            'category' => $data['category'] ?? null,
            'date' => $data['date'] ?? null,
        ]);

        // Update splits if provided
        if (isset($data['splits']) && is_array($data['splits'])) {
            $this->updateSplits($expenseId, $data['splits']);
        }

        return $expense;
    }

    /**
     * Delete an expense
     */
    public function deleteExpense(int $expenseId): bool
    {
        return $this->expenseRepository->delete($expenseId);
    }

    /**
     * Create expense splits (equal split)
     */
    public function createSplits(int $expenseId, array $splits): void
    {
        $expense = $this->getExpense($expenseId);

        if (!$expense) {
            return;
        }

        // If splits array contains user_ids, create equal splits
        if (isset($splits[0]['user_id']) && !isset($splits[0]['share_amount'])) {
            $equalShare = $expense->amount / count($splits);
            foreach ($splits as $split) {
                ExpenseSplit::create([
                    'expense_id' => $expenseId,
                    'user_id' => $split['user_id'],
                    'share_amount' => $equalShare,
                ]);
            }
        } else {
            // Use provided split amounts
            $this->expenseRepository->addSplits($expenseId, $splits);
        }
    }

    /**
     * Update expense splits
     */
    public function updateSplits(int $expenseId, array $splits): void
    {
        // Delete existing splits
        ExpenseSplit::where('expense_id', $expenseId)->delete();

        // Create new splits
        $this->createSplits($expenseId, $splits);
    }

    /**
     * Get expense splits
     */
    public function getExpenseSplits(int $expenseId): Collection
    {
        return ExpenseSplit::where('expense_id', $expenseId)->get();
    }

    /**
     * Get user's total owed/owe in a group
     */
    public function getUserBalance(int $groupId, int $userId): float
    {
        $splits = ExpenseSplit::whereHas('expense', function ($query) use ($groupId) {
            $query->where('group_id', $groupId);
        })
            ->where('user_id', $userId)
            ->sum('share_amount');

        $paid = Expense::where('group_id', $groupId)
            ->where('paid_by', $userId)
            ->sum('amount');

        return $paid - $splits;
    }
}
