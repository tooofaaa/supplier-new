<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class WarehouseController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index()
    {
        $supplierId = $this->supplierId();

        $zones = DB::table('warehouse_zones')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $myBookings = DB::table('warehouse_bookings')
            ->where('requester_type', 'supplier')
            ->where('supplier_id', $supplierId)
            ->join('warehouse_zones', 'warehouse_zones.id', '=', 'warehouse_bookings.zone_id')
            ->select('warehouse_bookings.*', 'warehouse_zones.name as zone_name')
            ->orderByDesc('warehouse_bookings.created_at')
            ->get();

        return Inertia::render('Warehouse/Index', compact('zones', 'myBookings'));
    }

    public function book(Request $request)
    {
        $supplierId = $this->supplierId();

        $request->validate([
            'zone_id'      => 'required|integer',
            'size_m2'      => 'required|numeric|min:1',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after:start_date',
            'requirements' => 'nullable|array',
        ]);

        $zone = DB::table('warehouse_zones')->find($request->zone_id);

        if ($zone->available_capacity_m2 < $request->size_m2) {
            return back()->withErrors(['size_m2' => 'Requested size exceeds available capacity.']);
        }

        $days          = now()->parse($request->start_date)->diffInDays($request->end_date);
        $estimatedCost = $request->size_m2 * $zone->rate_per_m2_day * $days;

        DB::table('warehouse_bookings')->insert([
            'zone_id'           => $request->zone_id,
            'requester_type'    => 'supplier',
            'supplier_id'       => $supplierId,
            'customer_id'       => null,
            'size_m2'           => $request->size_m2,
            'start_date'        => $request->start_date,
            'end_date'          => $request->end_date,
            'total_cost'        => $estimatedCost,
            'requirements_json' => json_encode($request->input('requirements', [])),
            'status'            => 'pending',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return back()->with('success', 'Booking request submitted for admin approval.');
    }
}
