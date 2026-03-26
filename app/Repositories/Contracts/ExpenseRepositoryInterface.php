<?php

namespace App\Repositories\Contracts;

use App\Models\Expense;
use Illuminate\Support\Collection;

interface ExpenseRepositoryInterface
{
    public function find(int $id): ?Expense;

    public function findByGroup(int $groupId): Collection;

    public function create(array $data): Expense;

    public function update(int $id, array $data): Expense;

    public function delete(int $id): bool;

    public function addSplits(int $expenseId, array $splits): void;
}
