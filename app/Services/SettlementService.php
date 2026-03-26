<?php

namespace App\Services;

use App\Models\Settlement;
use App\Repositories\Contracts\SettlementRepositoryInterface;
use Illuminate\Support\Collection;

class SettlementService
{
    public function __construct(
        protected SettlementRepositoryInterface $settlementRepository,
        protected ActivityService $activityService
    ) {}

    /**
     * Get settlements for a group
     */
    public function getGroupSettlements(int $groupId): Collection
    {
        return $this->settlementRepository->findByGroup($groupId);
    }

    /**
     * Create a settlement
     */
    public function createSettlement(int $groupId, int $payerId, int $payeeId, float $amount, ?string $note = null): Settlement
    {
        $settlement = $this->settlementRepository->create([
            'group_id' => $groupId,
            'payer_id' => $payerId,
            'payee_id' => $payeeId,
            'amount' => $amount,
            'note' => $note,
            'settled_at' => now(),
        ]);

        // Log activity
        $this->activityService->logActivity(
            $groupId,
            $payerId,
            'settlement_created',
            'Settlement',
            $settlement->id,
            "Settlement of {$amount} to user {$payeeId}"
        );

        return $settlement;
    }

    /**
     * Get settlement between two users
     */
    public function getSettlementBetween(int $groupId, int $payerId, int $payeeId): ?Settlement
    {
        return $this->settlementRepository->getByPair($groupId, $payerId, $payeeId);
    }
}
