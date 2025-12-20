<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = $this->user();
        $tab = request('tab', 'unread') === 'read' ? 'read' : 'unread';

        $query = $user->notifications()->orderByDesc('created_at');
        $notifications = ($tab === 'unread')
            ? $query->where('is_read', false)->get()
            : $query->where('is_read', true)->get();

        return view('pages.notifications', [
            'user'           => $user,
            'notifications'  => $notifications,
            'tab'            => $tab,
            'counts'         => [
                'unread' => $user->notifications()->where('is_read', false)->count(),
                'read'   => $user->notifications()->where('is_read', true)->count(),
            ],
        ]);
    }

    public function markAsRead(Notification $notification)
    {
        $user = $this->user();
        abort_unless($notification->receiver_id === $user->user_id, 403);

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notificação marcada como lida.');
    }

    public function destroy(Notification $notification)
    {
        $user = $this->user();
        abort_unless($notification->receiver_id === $user->user_id, 403);

        $notification->delete();

        return back()->with('success', 'Notificação eliminada.');
    }

}
