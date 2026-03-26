<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * List user notifications
     */
    public function index()
    {
        $user = auth()->user();
        $notifications = $this->notificationService->getUserNotifications($user->id);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $id)
    {
        $user = auth()->user();
        $this->notificationService->markAsRead($user->id, $id);

        return back()->with('success', 'Notification marked as read');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $user = auth()->user();
        $this->notificationService->markAllAsRead($user->id);

        return back()->with('success', 'All notifications marked as read');
    }
}
