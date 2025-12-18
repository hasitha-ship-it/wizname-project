<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get recent notifications (latest 3 for dropdown)
     */
    public function getRecent()
    {
        $notifications = $this->notificationService->getAllNotifications(auth()->id(), 3);
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $this->notificationService->getUnreadNotifications(auth()->id())->count()
        ]);
    }

    /**
     * Get all notifications
     */
    public function index()
    {
        $notifications = $this->notificationService->getAllNotifications(auth()->id(), 50);
        $unreadCount = $this->notificationService->getUnreadNotifications(auth()->id())->count();
        
        return view('user.notifications', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $notification = $this->notificationService->markAsRead($id);
        
        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    /**
     * Mark all as read
     */
    public function markAllAsRead()
    {
        $count = $this->notificationService->markAllAsRead(auth()->id());
        
        return response()->json([
            'success' => true,
            'message' => "{$count} notifications marked as read"
        ]);
    }
}
