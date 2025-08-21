<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\NotificationHelper;

class NotificationController extends Controller
{
     public function markAsRead($notificationId)
    {
        NotificationHelper::markAsRead($notificationId);
        return response()->json(['success' => true, 'message' => 'Notification marked as read.']);
    }

    public function delete($notificationId)
    {
        $notification = NotificationHelper::deleteNotification($notificationId);
        return response()->json(['success' => true, 'message' => 'Notification deleted.']);
    }
}
