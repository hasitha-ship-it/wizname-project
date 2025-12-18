<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Create an offer received notification
     */
    public function createOfferReceivedNotification($receiverId, $domain, $offerAmount, $senderName)
    {
        return Notification::create([
            'user_id' => $receiverId,
            'type' => 'offer_received',
            'title' => 'New Offer Received!',
            'message' => "You received an offer of $" . number_format($offerAmount, 2) . " for {$domain} from {$senderName}",
            'data' => [
                'domain' => $domain,
                'offer_amount' => $offerAmount,
                'sender_name' => $senderName,
            ],
        ]);
    }

    /**
     * Create a first domain purchase notification
     */
    public function createFirstDomainNotification($userId, $domain)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => 'domain_purchased',
            'title' => 'Congratulations! 🎉',
            'message' => "Welcome to Wizname! You've successfully purchased your first domain: {$domain}",
            'data' => [
                'domain' => $domain,
                'is_first' => true,
            ],
        ]);
    }

    /**
     * Create an offer status notification (accepted/declined)
     */
    public function createOfferStatusNotification($senderId, $domain, $offerAmount, $status)
    {
        $statusText = $status === 'accepted' ? 'Accepted' : 'Declined';
        $emoji = $status === 'accepted' ? '✅' : '❌';
        
        return Notification::create([
            'user_id' => $senderId,
            'type' => "offer_{$status}",
            'title' => "Offer {$statusText} {$emoji}",
            'message' => "Your offer of $" . number_format($offerAmount, 2) . " for {$domain} was {$status}",
            'data' => [
                'domain' => $domain,
                'offer_amount' => $offerAmount,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Create a renewal reminder notification
     */
    public function createRenewalReminderNotification($userId, $domain, $daysUntilExpiry, $renewalPrice)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => 'renewal_reminder',
            'title' => 'Renewal Reminder',
            'message' => "Domain {$domain} expires in {$daysUntilExpiry} days. Renewal price: $" . number_format($renewalPrice, 2),
            'data' => [
                'domain' => $domain,
                'days_until_expiry' => $daysUntilExpiry,
                'renewal_price' => $renewalPrice,
            ],
        ]);
    }

    /**
     * Get unread notifications for a user
     */
    public function getUnreadNotifications($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get all notifications for a user
     */
    public function getAllNotifications($userId, $limit = 20)
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }
        return $notification;
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
