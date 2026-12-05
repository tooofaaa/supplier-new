<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StaffController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index()
    {
        $supplierId = $this->supplierId();
        $staff      = DB::table('supplier_staff')
            ->where('supplier_id', $supplierId)
            ->get();

        return Inertia::render('Staff/Index', compact('staff'));
    }

    public function invite(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'role'  => 'required|in:owner,staff',
        ]);

        $supplierId = $this->supplierId();

        DB::table('supplier_staff')->insert([
            'supplier_id'    => $supplierId,
            'portal_user_id' => 0,
            'role'           => $request->role,
            'is_active'      => 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return back()->with('success', 'Invitation sent to ' . $request->email);
    }

    public function revoke($id)
    {
        $supplierId = $this->supplierId();
        DB::table('supplier_staff')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->update(['is_active' => 0, 'updated_at' => now()]);

        return back()->with('success', 'Access revoked.');
    }
}
