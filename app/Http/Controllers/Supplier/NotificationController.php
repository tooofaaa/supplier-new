<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class NotificationController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index()
    {
        $supplierId    = $this->supplierId();
        $authUserId    = DB::table('suppliers')->where('id', $supplierId)->value('portal_user_id');
        $notifications = DB::table('notifications')
            ->where('user_id', $authUserId)
            ->orderByDesc('created_at')
            ->paginate(30);

        return Inertia::render('Notifications/Index', compact('notifications'));
    }

    public function markRead($id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->update(['is_read' => 1, 'read_at' => now(), 'updated_at' => now()]);

        return back();
    }

    public function markAllRead()
    {
        $supplierId = $this->supplierId();
        $authUserId = DB::table('suppliers')->where('id', $supplierId)->value('portal_user_id');

        DB::table('notifications')
            ->where('user_id', $authUserId)
            ->where('is_read', 0)
            ->update(['is_read' => 1, 'read_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
