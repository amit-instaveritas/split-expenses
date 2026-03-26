<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\BalanceService;
use App\Services\GroupService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class BalanceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected BalanceService $balanceService,
        protected GroupService $groupService
    ) {}

    /**
     * Get group balances
     */
    public function show(int $groupId): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            if (!$this->groupService->isMember($groupId, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $balances = $this->balanceService->calculateGroupBalances($groupId);
            $simplified = $this->balanceService->simplifyDebts($groupId);

            return $this->successResponse([
                'balances' => $balances,
                'simplified_transactions' => $simplified,
            ], 'Balances retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
