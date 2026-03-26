<?php

namespace App\Services;

use App\Models\User;

class NotificationService
{
    /**
     * Send notification to user
     */
    public function notify(User $user, string $type, array $data): void
    {
        // Store in database for later retrieval via API
        $user->notify(new \Illuminate\Notifications\DatabaseNotification());
    }

    /**
     * Get user notifications
     */
    public function getUserNotifications(int $userId, bool $unreadOnly = false)
    {
        $query = User::find($userId)?->notifications();

        if ($unreadOnly) {
            $query = $query->whereNull('read_at');
        }

        return $query?->latest()->get();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(string $notificationId): void
    {
        \Illuminate\Notifications\DatabaseNotification::find($notificationId)?->markAsRead();
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(int $userId): void
    {
        User::find($userId)?->notifications()->update(['read_at' => now()]);
    }
}
