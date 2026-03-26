<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Services\ExpenseService;
use App\Services\GroupService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ExpenseController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ExpenseService $expenseService,
        protected GroupService $groupService
    ) {}

    /**
     * Get expenses for a group
     */
    public function index(int $groupId): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            if (!$this->groupService->isMember($groupId, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $expenses = $this->expenseService->getGroupExpenses($groupId);

            return $this->successResponse(
                ExpenseResource::collection($expenses),
                'Expenses retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Create a new expense
     */
    public function store(StoreExpenseRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $groupId = $request->validated()['group_id'];

            if (!$this->groupService->isMember($groupId, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $expense = $this->expenseService->createExpense(
                $groupId,
                $user->id,
                $request->validated()
            );

            return $this->successResponse(
                new ExpenseResource($expense),
                'Expense created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Update an expense
     */
    public function update(int $id, UpdateExpenseRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $expense = $this->expenseService->getExpense($id);

            if (!$expense) {
                return $this->errorResponse('Expense not found', 404);
            }

            if ($expense->paid_by !== $user->id && !$this->groupService->isAdmin($expense->group_id, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $updated = $this->expenseService->updateExpense($id, $request->validated());

            return $this->successResponse(
                new ExpenseResource($updated),
                'Expense updated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Delete an expense
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $expense = $this->expenseService->getExpense($id);

            if (!$expense) {
                return $this->errorResponse('Expense not found', 404);
            }

            if ($expense->paid_by !== $user->id && !$this->groupService->isAdmin($expense->group_id, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $this->expenseService->deleteExpense($id);

            return $this->successResponse(null, 'Expense deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}
