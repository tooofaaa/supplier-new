<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Events\WalletTransactionCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class WalletController extends Controller
{
    private function getWallet()
    {
        $supplierId = DB::table('suppliers')
            ->where('portal_user_id', auth()->id())
            ->value('id');

        return DB::table('supplier_wallets')
            ->where('supplier_id', $supplierId)
            ->first();
    }

    public function index()
    {
        $wallet = $this->getWallet();

        $transactions = $wallet
            ? DB::table('wallet_transactions')
                ->where('wallet_type', 'supplier')
                ->where('wallet_id', $wallet->id)
                ->orderByDesc('created_at')
                ->paginate(20)
            : null;

        $withdrawalRequests = $wallet
            ? DB::table('withdrawal_requests')
                ->where('wallet_type', 'supplier')
                ->where('wallet_id', $wallet->id)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
            : [];

        $supplierId  = $wallet
            ? DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id')
            : null;
        $bankAccounts = $supplierId
            ? DB::table('supplier_bank_accounts')->where('supplier_id', $supplierId)->get()
            : [];

        return Inertia::render('Wallet/Index', compact('wallet', 'transactions', 'withdrawalRequests', 'bankAccounts'));
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount'          => 'required|numeric|min:100',
            'bank_account_id' => 'required|integer',
        ]);

        $wallet = $this->getWallet();

        if (!$wallet || $wallet->balance < $request->amount) {
            return back()->withErrors(['amount' => 'Insufficient balance.']);
        }

        $bank = DB::table('supplier_bank_accounts')->find($request->bank_account_id);

        DB::table('withdrawal_requests')->insert([
            'wallet_type'          => 'supplier',
            'wallet_id'            => $wallet->id,
            'amount'               => $request->amount,
            'iban'                 => $bank->iban,
            'account_holder'  => $bank->account_holder,
            'bank_name'            => $bank->bank_name,
            'status'               => 'pending',
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        // Broadcast wallet debit event for realtime notification.
        $amount = (float) $request->amount;
        $newBalance = (float) $wallet->balance; // balance not yet debited (request still pending)
        event(new WalletTransactionCreated('supplier', $wallet->id, 'debit', $amount, $newBalance));

        return back()->with('success', 'Withdrawal request submitted. Processing within 3 business days.');
    }
}
