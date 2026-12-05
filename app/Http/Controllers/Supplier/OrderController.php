<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Events\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OrderController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index(Request $request)
    {
        $supplierId = $this->supplierId();

        $orders = DB::table('orders')
            ->where('supplier_id', $supplierId)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Orders/Index', [
            'orders'  => $orders,
            'filters' => $request->only(['status']),
        ]);
    }

    public function show($id)
    {
        $supplierId = $this->supplierId();

        $order   = DB::table('orders')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->firstOrFail();
        $items   = DB::table('order_items')->where('order_id', $id)->get();
        $history = DB::table('order_status_history')
            ->where('order_id', $id)
            ->orderBy('created_at')
            ->get();

        return Inertia::render('Orders/Show', compact('order', 'items', 'history'));
    }

    private function updateOrderStatus($id, $status, $notes = '')
    {
        $supplierId = $this->supplierId();

        $order = DB::table('orders')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->first();

        if (! $order) {
            return;
        }

        $oldStatus = $order->status;
        $customerId = (int) $order->customer_id;

        DB::table('orders')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->update(['status' => $status, 'updated_at' => now()]);

        DB::table('order_status_history')->insert([
            'order_id'   => $id,
            'old_status' => $oldStatus,
            'new_status' => $status,
            'actor_type' => 'supplier',
            // actor_id FK → auth_users.id = supplier's portal_user_id
            'actor_id'   => DB::table('suppliers')->where('id', $supplierId)->value('portal_user_id') ?? auth()->id(),
            'notes'      => $notes,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        event(new OrderStatusChanged($id, $customerId, $supplierId, $oldStatus, $status));
    }

    public function confirm(Request $request, $id)
    {
        $this->updateOrderStatus($id, 'confirmed', $request->input('notes', ''));
        return back()->with('success', 'Order confirmed.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required']);
        $this->updateOrderStatus($id, 'rejected', $request->reason);
        return back()->with('success', 'Order rejected.');
    }

    public function ship(Request $request, $id)
    {
        $request->validate([
            'tracking_number' => 'required',
            'carrier'         => 'required',
        ]);

        $this->updateOrderStatus($id, 'shipped');

        DB::table('order_shipments')->insert([
            'order_id'         => $id,
            'tracking_number'  => $request->tracking_number,
            'carrier'          => $request->carrier,
            'shipped_at'       => now(),
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return back()->with('success', 'Order marked as shipped.');
    }

    public function deliver(Request $request, $id)
    {
        $this->updateOrderStatus($id, 'delivered');
        return back()->with('success', 'Order marked as delivered.');
    }
}
