<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = $this->user();

        return view('pages.notifications', [
            'user' => $user,
            'notifications' => $user->normalNotifications(),
        ]);
    }

}
