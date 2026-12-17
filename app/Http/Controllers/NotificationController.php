<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function read(Request $request, string $notificationId): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($notificationId);

        $notification->markAsRead();

        $destination = match ($notification->data['type'] ?? null) {
            'community_needs_approval' => route('admin'),
            'community_approved' => route('community.show', $notification->data['community_id']),
            default => route('notifications.index'),
        };

        return redirect()->to($destination);
    }
}
