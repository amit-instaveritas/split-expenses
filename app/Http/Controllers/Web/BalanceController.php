<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BalanceService;
use App\Services\GroupService;

class BalanceController extends Controller
{
    public function __construct(
        protected BalanceService $balanceService,
        protected GroupService $groupService
    ) {}

    /**
     * Show group balances
     */
    public function show(int $groupId)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        $balances = $this->balanceService->calculateGroupBalances($groupId);

        return view('balances.show', compact('group', 'balances'));
    }
}
