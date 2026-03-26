<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Collection;

class ActivityService
{
    /**
     * Log an activity
     */
    public function logActivity(
        int $groupId,
        int $userId,
        string $action,
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?string $description = null,
        ?array $metadata = null
    ): ActivityLog {
        return ActivityLog::create([
            'group_id' => $groupId,
            'user_id' => $userId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Get group activity logs
     */
    public function getGroupActivity(int $groupId, int $limit = 50): Collection
    {
        return ActivityLog::where('group_id', $groupId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get user activity logs
     */
    public function getUserActivity(int $userId, int $limit = 50): Collection
    {
        return ActivityLog::where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get();
    }
}
