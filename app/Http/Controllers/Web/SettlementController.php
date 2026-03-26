<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settlement\StoreSettlementRequest;
use App\Services\SettlementService;
use App\Services\GroupService;

class SettlementController extends Controller
{
    public function __construct(
        protected SettlementService $settlementService,
        protected GroupService $groupService
    ) {}

    /**
     * Show settlements for a group
     */
    public function index(int $groupId)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        $settlements = $this->settlementService->getGroupSettlements($groupId);

        return view('settlements.index', compact('group', 'settlements'));
    }

    /**
     * Show settlement create form
     */
    public function create(int $groupId)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        return view('settlements.create', compact('group'));
    }

    /**
     * Store new settlement
     */
    public function store(StoreSettlementRequest $request)
    {
        $user = auth()->user();
        $groupId = $request->validated()['group_id'];
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        $validated = $request->validated();

        $settlement = $this->settlementService->createSettlement(
            $groupId,
            $user->id,
            $validated['payee_id'],
            $validated['amount'],
            $validated['note'] ?? null
        );

        return redirect()->route('settlements.index', $groupId)->with('success', 'Settlement recorded successfully');
    }
}
