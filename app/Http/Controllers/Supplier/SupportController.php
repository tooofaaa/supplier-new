<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SupportController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index()
    {
        $supplierId = $this->supplierId();
        $tickets    = DB::table('support_tickets')
            ->where('requester_type', 'supplier')
            ->where('requester_id', $supplierId)
            ->orderByDesc('created_at')
            ->paginate(20);

        return Inertia::render('Support/Index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket   = DB::table('support_tickets')->find($id);
        $messages = DB::table('support_ticket_messages')
            ->where('ticket_id', $id)
            ->orderBy('created_at')
            ->get();

        return Inertia::render('Support/Show', compact('ticket', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject'     => 'required|string',
            'description' => 'required|string',
            'category'    => 'nullable|string',
            'priority'    => 'nullable|in:low,medium,high',
        ]);

        $supplierId = $this->supplierId();

        DB::table('support_tickets')->insert([
            'requester_type' => 'supplier',
            'requester_id'   => $supplierId,
            'subject'        => $request->subject,
            'description'    => $request->description,
            'category'       => $request->input('category', 'general'),
            'priority'       => $request->input('priority', 'medium'),
            'status'         => 'open',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('support.index')->with('success', 'Ticket created.');
    }
}
