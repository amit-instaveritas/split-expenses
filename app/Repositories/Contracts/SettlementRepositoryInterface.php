<?php

namespace App\Repositories\Contracts;

use App\Models\Settlement;
use Illuminate\Support\Collection;

interface SettlementRepositoryInterface
{
    public function find(int $id): ?Settlement;

    public function findByGroup(int $groupId): Collection;

    public function create(array $data): Settlement;

    public function getByPair(int $groupId, int $payerId, int $payeeId): ?Settlement;
}
