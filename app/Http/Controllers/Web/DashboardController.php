<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GroupService;

class DashboardController extends Controller
{
    public function __construct(protected GroupService $groupService) {}

    public function index()
    {
        $user = auth()->user();
        $groups = $this->groupService->getUserGroups($user->id);

        return view('dashboard.index', compact('groups'));
    }
}
