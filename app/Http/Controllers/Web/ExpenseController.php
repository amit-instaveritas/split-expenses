<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Services\ExpenseService;
use App\Services\GroupService;

class ExpenseController extends Controller
{
    public function __construct(
        protected ExpenseService $expenseService,
        protected GroupService $groupService
    ) {}

    public function index(int $groupId)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        $expenses = $this->expenseService->getGroupExpenses($groupId);

        return view('expenses.index', compact('group', 'expenses'));
    }

    public function create(int $groupId)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        return view('expenses.create', compact('group'));
    }

    public function store(StoreExpenseRequest $request)
    {
        $user = auth()->user();
        $groupId = $request->validated()['group_id'];
        $paidBy = $request->validated()['paid_by'];

        if (!$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        // Get validated data
        $data = $request->validated();

        // Auto-generate equal splits if not provided
        if (!isset($data['splits']) || empty($data['splits'])) {
            $group = $this->groupService->getGroup($groupId);
            $memberCount = $group->members->count();
            $splitAmount = $data['amount'] / $memberCount;

            $data['splits'] = [];
            foreach ($group->members as $member) {
                $data['splits'][] = [
                    'user_id' => $member->id,
                    'share_amount' => $splitAmount,
                ];
            }
        }

        $expense = $this->expenseService->createExpense($groupId, $paidBy, $data);

        return redirect()->route('expenses.index', $groupId)->with('success', 'Expense created successfully');
    }

    public function edit(int $id)
    {
        $user = auth()->user();
        $expense = $this->expenseService->getExpense($id);

        if (!$expense || !$this->groupService->isMember($expense->group_id, $user->id)) {
            return abort(403);
        }

        return view('expenses.edit', compact('expense'));
    }

    public function update(int $id, UpdateExpenseRequest $request)
    {
        $user = auth()->user();
        $expense = $this->expenseService->getExpense($id);

        if (!$expense || !$this->groupService->isMember($expense->group_id, $user->id)) {
            return abort(403);
        }

        $this->expenseService->updateExpense($id, $request->validated());

        return redirect()->route('expenses.index', $expense->group_id)->with('success', 'Expense updated successfully');
    }

    public function destroy(int $id)
    {
        $user = auth()->user();
        $expense = $this->expenseService->getExpense($id);

        if (!$expense || !$this->groupService->isMember($expense->group_id, $user->id)) {
            return abort(403);
        }

        $groupId = $expense->group_id;
        $this->expenseService->deleteExpense($id);

        return redirect()->route('expenses.index', $groupId)->with('success', 'Expense deleted successfully');
    }
}
