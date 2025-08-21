<?php

namespace App\Helpers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationHelper
{
    // Create a notification for a specific user
  public static function createUserNotification($userId, $title, $message, $link = null, $type = 'general')
{
    Notification::create([
        'user_id' => $userId,
        'title' => $title,
        'message' => $message,
        'content' => $message, // Provide a value for 'content'
        'link' => $link,
        'type' => $type,
    ]);
}


    // Create a global notification (visible to all admins)
   public static function createGlobalNotification($title, $message, $link = null, $type = 'general')
{
    $admins = \App\Models\User::where('role', 'admin')->get();

    foreach ($admins as $admin) {
        Notification::create([
            'user_id' => $admin->id,
            'title' => $title,
            'message' => $message,
            'content' => $message, // Provide a value for 'content'
            'link' => $link,
            'type' => $type,
        ]);
    }
}



    // Mark a notification as read
 public static function getNotifications()
    {
        return Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public static function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->is_read = true;
            $notification->save();
        }
    }

    public static function deleteNotification($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->delete();
        }
    }
}
