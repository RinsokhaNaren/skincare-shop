<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Bell dropdown feed — polled periodically from the admin layout.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn ($n) => [
                'id' => $n->id,
                'order_id' => $n->data['order_id'] ?? null,
                'customer_name' => $n->data['customer_name'] ?? null,
                'total' => $n->data['total'] ?? null,
                'payment_method' => $n->data['payment_method'] ?? null,
                'read' => $n->read_at !== null,
                'created_at' => $n->created_at->diffForHumans(),
            ]);

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        $orderId = $notification->data['order_id'] ?? null;

        return $orderId
            ? redirect()->route('admin.orders.show', $orderId)
            : back();
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }
}
