<?php

namespace App\Repositories\Contracts;

use App\Models\Group;
use Illuminate\Support\Collection;
use Illuminate\Pagination\Paginator;

interface GroupRepositoryInterface
{
    public function find(int $id): ?Group;

    public function findAll(): Collection;

    public function findByUser(int $userId): Collection;

    public function create(array $data): Group;

    public function update(int $id, array $data): Group;

    public function delete(int $id): bool;

    public function addMember(int $groupId, int $userId, array $data): void;

    public function removeMember(int $groupId, int $userId): bool;
}
