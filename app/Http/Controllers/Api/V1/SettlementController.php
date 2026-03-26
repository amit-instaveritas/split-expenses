<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settlement\StoreSettlementRequest;
use App\Http\Resources\SettlementResource;
use App\Services\GroupService;
use App\Services\SettlementService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class SettlementController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected SettlementService $settlementService,
        protected GroupService $groupService
    ) {}

    /**
     * Get settlements for a group
     */
    public function index(int $groupId): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            if (!$this->groupService->isMember($groupId, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $settlements = $this->settlementService->getGroupSettlements($groupId);

            return $this->successResponse(
                SettlementResource::collection($settlements),
                'Settlements retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Create a settlement
     */
    public function store(StoreSettlementRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $validated = $request->validated();

            if (!$this->groupService->isMember($validated['group_id'], $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $settlement = $this->settlementService->createSettlement(
                $validated['group_id'],
                $user->id,
                $validated['payee_id'],
                $validated['amount'],
                $validated['note'] ?? null
            );

            return $this->successResponse(
                new SettlementResource($settlement),
                'Settlement created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}
