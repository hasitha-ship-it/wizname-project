@extends('layouts.user')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<style>
    .page-header {
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
    }
    
    .mark-all-btn {
        background: transparent;
        border: 1px solid #2a2a2a;
        color: #9ca3af;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .mark-all-btn:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
    
    .notifications-container {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .notification-item {
        padding: 20px 24px;
        border-bottom: 1px solid #2a2a2a;
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        gap: 16px;
    }
    
    .notification-item:last-child {
        border-bottom: none;
    }
    
    .notification-item:hover {
        background: #222222;
    }
    
    .notification-item.unread {
        background: rgba(255, 164, 31, 0.05);
    }
    
    .notification-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 164, 31, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffa41f;
        font-size: 20px;
        flex-shrink: 0;
    }
    
    .notification-content {
        flex: 1;
        min-width: 0;
    }
    
    .notification-title {
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 6px;
    }
    
    .notification-message {
        color: #9ca3af;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 8px;
    }
    
    .notification-time {
        color: #6b7280;
        font-size: 13px;
    }
    
    .notification-dot {
        width: 10px;
        height: 10px;
        background: #ffa41f;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 6px;
    }
    
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #9ca3af;
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
</style>

<div class="page-header">
    <h2>All Notifications</h2>
    @if($unreadCount > 0)
    <button class="mark-all-btn" onclick="markAllAsRead()">
        <i class="fa-solid fa-check-double"></i> Mark All as Read
    </button>
    @endif
</div>

<div class="notifications-container">
    @forelse($notifications as $notification)
    <div class="notification-item {{ $notification->isUnread() ? 'unread' : '' }}" onclick="markAsRead({{ $notification->id }})">
        <div class="notification-icon">
            <i class="fa-solid {{ getNotificationIcon($notification->type) }}"></i>
        </div>
        <div class="notification-content">
            <div class="notification-title">{{ $notification->title }}</div>
            <div class="notification-message">{{ $notification->message }}</div>
            <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
        </div>
        @if($notification->isUnread())
        <div class="notification-dot"></div>
        @endif
    </div>
    @empty
    <div class="empty-state">
        <i class="fa-solid fa-bell"></i>
        <p style="font-size: 18px; margin-bottom: 8px;">No Notifications</p>
        <p>You don't have any notifications yet</p>
    </div>
    @endforelse
</div>

<script>
async function markAsRead(notificationId) {
    try {
        await fetch(`/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });
        
        // Reload page
        window.location.reload();
    } catch (error) {
        console.error('Error:', error);
    }
}

async function markAllAsRead() {
    try {
        await fetch('{{ route("notifications.readAll") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });
        
        // Reload page
        window.location.reload();
    } catch (error) {
        console.error('Error:', error);
    }
}
</script>

@php
function getNotificationIcon($type) {
    $icons = [
        'offer_received' => 'fa-tag',
        'offer_accepted' => 'fa-check-circle',
        'offer_declined' => 'fa-times-circle',
        'domain_purchased' => 'fa-trophy',
        'renewal_reminder' => 'fa-clock'
    ];
    return $icons[$type] ?? 'fa-bell';
}
@endphp
@endsection
