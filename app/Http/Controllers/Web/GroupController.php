<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Group\AddMemberRequest;
use App\Http\Requests\Group\StoreGroupRequest;
use App\Services\GroupService;
use App\Services\MemberService;
use App\Services\BalanceService;

class GroupController extends Controller
{
    public function __construct(
        protected GroupService $groupService,
        protected MemberService $memberService,
        protected BalanceService $balanceService
    ) {}

    public function index()
    {
        $user = auth()->user();
        $groups = $this->groupService->getUserGroups($user->id);

        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(StoreGroupRequest $request)
    {
        $user = auth()->user();
        $group = $this->groupService->createGroup($user, $request->validated());

        return redirect()->route('groups.show', $group)->with('success', 'Group created successfully');
    }

    public function show(int $id)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($id);

        if (!$group || !$this->groupService->isMember($id, $user->id)) {
            return abort(403);
        }

        // Eager load all relationships for tab data
        $group->load([
            'members',
            'expenses.paidByUser',
            'expenses.splits.user',
            'settlements.payer',
            'settlements.payee',
            'activityLogs.user',
        ]);

        // Calculate balances for dashboard
        $memberBalances = $this->balanceService->calculateGroupBalances($id);
        $debtTransactions = $this->balanceService->simplifyDebts($id);

        return view('groups.show', compact('group', 'memberBalances', 'debtTransactions'));
    }

    public function addMember(int $id, AddMemberRequest $request)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($id);

        if (!$group || !$this->groupService->isAdmin($id, $user->id)) {
            return abort(403);
        }

        $this->memberService->addMember($id, $request->validated()['user_id'], $request->validated());

        return redirect()->route('groups.show', $group)->with('success', 'Member added successfully');
    }

    public function inactiveMembers(int $id)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($id);

        if (!$group || !$this->groupService->isMember($id, $user->id)) {
            return abort(403);
        }

        $inactiveMembers = $this->groupService->getInactiveMembers($id);
        $activeMembers = $this->groupService->getActiveMembers($id);

        return view('groups.inactive-members', compact('group', 'inactiveMembers', 'activeMembers'));
    }
}
