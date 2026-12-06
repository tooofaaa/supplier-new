<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Events\WalletTransactionCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class WalletController extends Controller
{
    private function getSupplier()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->first();
    }

    private function getWallet()
    {
        $supplier = $this->getSupplier();

        return $supplier
            ? DB::table('supplier_wallets')->where('supplier_id', $supplier->id)->first()
            : null;
    }

    public function index()
    {
        $wallet = $this->getWallet();
        $supplier = $this->getSupplier();
        $portalUserId = $supplier?->portal_user_id ?? auth()->id();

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
                ->where('owner_portal_user_id', $portalUserId)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
            : [];

        $bankAccounts = $supplier
            ? DB::table('supplier_bank_accounts')->where('supplier_id', $supplier->id)->get()
            : [];

        return Inertia::render('Wallet/Index', compact('wallet', 'transactions', 'withdrawalRequests', 'bankAccounts'));
    }

    public function requestWithdrawal(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:100',
            'bank_account_id' => 'required|integer',
        ]);

        $supplier = $this->getSupplier();
        if (!$supplier) {
            return back()->withErrors(['amount' => 'Supplier profile not found.']);
        }

        $wallet = $this->getWallet();
        if (!$wallet) {
            return back()->withErrors(['amount' => 'No wallet found.']);
        }

        $bank = DB::table('supplier_bank_accounts')
            ->where('id', $validated['bank_account_id'])
            ->where('supplier_id', $supplier->id)
            ->first();

        if (!$bank) {
            return back()->withErrors(['bank_account_id' => 'Bank account not found.']);
        }

        $amount = (float) $validated['amount'];
        $slaDays = (int) (DB::table('system_settings')->where('key', 'withdrawal_sla_days')->value('value') ?? 3);

        try {
            DB::transaction(function () use ($supplier, $wallet, $bank, $amount, $slaDays) {
                $locked = DB::table('supplier_wallets')
                    ->where('id', $wallet->id)
                    ->lockForUpdate()
                    ->first();

                if (!$locked || (float) $locked->balance < $amount) {
                    throw new \Exception('Insufficient balance.');
                }

                // Reserve balance into pending while the request is reviewed.
                DB::table('supplier_wallets')->where('id', $wallet->id)->update([
                    'balance'    => DB::raw('balance - ' . $amount),
                    'pending'    => DB::raw('pending + ' . $amount),
                    'updated_at' => now(),
                ]);

                DB::table('withdrawal_requests')->insert([
                    'wallet_type'          => 'supplier',
                    'owner_portal_user_id' => $supplier->portal_user_id,
                    'amount'               => $amount,
                    'bank_name'            => $bank->bank_name,
                    'account_holder'       => $bank->account_holder,
                    'iban'                 => $bank->iban,
                    'status'               => 'pending',
                    'rejection_reason'     => null,
                    'sla_deadline'         => now()->addDays($slaDays),
                    'processed_at'         => null,
                    'processed_by'         => $supplier->portal_user_id,
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }

        $newBalance = (float) DB::table('supplier_wallets')->where('id', $wallet->id)->value('balance');
        event(new WalletTransactionCreated('supplier', $wallet->id, 'debit', $amount, $newBalance));

        return back()->with('success', 'Withdrawal request submitted. Processing within 3 business days.');
    }
}