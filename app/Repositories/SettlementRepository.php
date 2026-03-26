<?php

namespace App\Repositories;

use App\Models\Settlement;
use App\Repositories\Contracts\SettlementRepositoryInterface;
use Illuminate\Support\Collection;

class SettlementRepository implements SettlementRepositoryInterface
{
    public function find(int $id): ?Settlement
    {
        return Settlement::find($id);
    }

    public function findByGroup(int $groupId): Collection
    {
        return Settlement::where('group_id', $groupId)->get();
    }

    public function create(array $data): Settlement
    {
        return Settlement::create($data);
    }

    public function getByPair(int $groupId, int $payerId, int $payeeId): ?Settlement
    {
        return Settlement::where('group_id', $groupId)
            ->where('payer_id', $payerId)
            ->where('payee_id', $payeeId)
            ->latest()
            ->first();
    }
}
