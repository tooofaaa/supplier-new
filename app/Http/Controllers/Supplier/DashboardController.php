<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $supplier = DB::table('suppliers')->where('portal_user_id', $userId)->first();

        if (!$supplier) {
            return Inertia::render('Dashboard', [
                'supplier'           => null,
                'stats'              => [],
                'verificationStatus' => 'incomplete',
                'recentOrders'       => [],
            ]);
        }

        $mtdStart = Carbon::now()->startOfMonth();

        $stats = [
            'totalOrders'   => DB::table('orders')
                ->where('supplier_id', $supplier->id)
                ->count(),
            'revenueMtd'    => DB::table('orders')
                ->where('supplier_id', $supplier->id)
                ->where('status', '!=', 'cancelled')
                ->where('created_at', '>=', $mtdStart)
                ->sum('total_cost') ?? 0,
            'activeProducts' => DB::table('products')
                ->where('supplier_id', $supplier->id)
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->count(),
            'lowStockCount' => DB::table('products')
                ->where('supplier_id', $supplier->id)
                ->whereRaw('stock_qty <= min_stock_alert')
                ->count(),
            'walletBalance' => DB::table('supplier_wallets')
                ->where('supplier_id', $supplier->id)
                ->value('balance') ?? 0,
            'pendingOrders' => DB::table('orders')
                ->where('supplier_id', $supplier->id)
                ->where('status', 'pending')
                ->count(),
        ];

        $recentOrders = DB::table('orders')
            ->where('supplier_id', $supplier->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard', [
            'supplier'           => $supplier,
            'stats'              => $stats,
            'verificationStatus' => $supplier->onboarding_status,
            'recentOrders'       => $recentOrders,
        ]);
    }
}
