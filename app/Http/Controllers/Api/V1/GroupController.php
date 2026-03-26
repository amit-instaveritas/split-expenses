<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Group\AddMemberRequest;
use App\Http\Requests\Group\StoreGroupRequest;
use App\Http\Resources\GroupResource;
use App\Services\GroupService;
use App\Services\MemberService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class GroupController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected GroupService $groupService,
        protected MemberService $memberService
    ) {}

    /**
     * Get all groups for authenticated user
     */
    public function index(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $groups = $this->groupService->getUserGroups($user->id);

            return $this->successResponse(
                GroupResource::collection($groups),
                'Groups retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Create a new group
     */
    public function store(StoreGroupRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $group = $this->groupService->createGroup($user, $request->validated());

            return $this->successResponse(
                new GroupResource($group),
                'Group created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Get a specific group
     */
    public function show(int $id): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $group = $this->groupService->getGroup($id);

            if (!$group) {
                return $this->errorResponse('Group not found', 404);
            }

            if (!$this->groupService->isMember($id, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            return $this->successResponse(
                new GroupResource($group),
                'Group retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Add a member to group
     */
    public function addMember(int $id, AddMemberRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $group = $this->groupService->getGroup($id);

            if (!$group) {
                return $this->errorResponse('Group not found', 404);
            }

            if (!$this->groupService->isAdmin($id, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $this->memberService->addMember($id, $request->validated()['user_id'], $request->validated());

            return $this->successResponse(
                new GroupResource($group->fresh()),
                'Member added successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Get inactive members in a group
     */
    public function inactiveMembers(int $id): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $group = $this->groupService->getGroup($id);

            if (!$group) {
                return $this->errorResponse('Group not found', 404);
            }

            if (!$this->groupService->isMember($id, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $inactiveMembers = $this->groupService->getInactiveMembers($id);
            $totalMembers = $group->members->count();

            return $this->successResponse(
                [
                    'total_members' => $totalMembers,
                    'active_count' => $totalMembers - $inactiveMembers->count(),
                    'inactive_count' => $inactiveMembers->count(),
                    'inactive_members' => $inactiveMembers->map(fn($m) => [
                        'id' => $m->id,
                        'name' => $m->name,
                        'email' => $m->email,
                        'joined_at' => $m->pivot->joined_at,
                    ])->values(),
                ],
                'Inactive members retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Get member activity summary
     */
    public function memberActivity(int $id, int $memberId): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            if (!$this->groupService->isMember($id, $user->id)) {
                return $this->errorResponse('Unauthorized', 403);
            }

            $summary = $this->groupService->getMemberActivitySummary($id, $memberId);

            if (empty($summary)) {
                return $this->errorResponse('Member not found in this group', 404);
            }

            return $this->successResponse(
                $summary,
                'Member activity retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
