<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ActivityService;
use App\Services\GroupService;

class ActivityController extends Controller
{
    public function __construct(
        protected ActivityService $activityService,
        protected GroupService $groupService
    ) {}

    /**
     * Show group activity log
     */
    public function index(int $groupId)
    {
        $user = auth()->user();
        $group = $this->groupService->getGroup($groupId);

        if (!$group || !$this->groupService->isMember($groupId, $user->id)) {
            return abort(403);
        }

        $activities = $this->activityService->getGroupActivity($groupId);

        return view('activity.index', compact('group', 'activities'));
    }
}
