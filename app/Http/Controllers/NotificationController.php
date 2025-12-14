<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = $this->user();
        $userId = $this->userId();

        $notifications = Notification::where('receiver_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.notifications', [
            'user' => $user,
            'notifications' => $notifications,
        ]);
    }
}
