<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CompanyController extends Controller
{
    private function supplier()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->first();
    }

    public function index()
    {
        $supplier     = $this->supplier();
        $documents    = $supplier
            ? DB::table('supplier_documents')->where('supplier_id', $supplier->id)->get()
            : [];
        $bankAccounts = $supplier
            ? DB::table('supplier_bank_accounts')->where('supplier_id', $supplier->id)->get()
            : [];

        return Inertia::render('Company/Profile', compact('supplier', 'documents', 'bankAccounts'));
    }

    public function update(Request $request)
    {
        $supplier  = $this->supplier();
        $validated = $request->validate([
            'supplier_name' => 'required|string',
            'phone'         => 'nullable|string',
            'address'       => 'nullable|string',
            'city'          => 'nullable|string',
            'website_url'   => 'nullable|url',
        ]);

        DB::table('suppliers')
            ->where('id', $supplier->id)
            ->update(array_merge($validated, ['updated_at' => now()]));

        return back()->with('success', 'Company profile updated.');
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'file'          => 'required|file|mimes:pdf|max:10240',
        ]);

        $supplier = $this->supplier();
        $path     = $request->file('file')->store("supplier-docs/{$supplier->id}", 'local');

        DB::table('supplier_documents')->updateOrInsert(
            ['supplier_id' => $supplier->id, 'document_type' => $request->document_type],
            [
                'file_path'     => $path,
                'original_name' => $request->file('file')->getClientOriginalName(),
                'expiry_date'   => $request->input('expiry_date'),
                'uploaded_at'   => now(),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]
        );

        return back()->with('success', 'Document uploaded.');
    }

    public function addBankAccount(Request $request)
    {
        $request->validate([
            'iban'                 => 'required|string|min:24|max:34',
            'account_holder'  => 'required|string',
            'bank_name'            => 'required|string',
        ]);

        $supplier = $this->supplier();
        DB::table('supplier_bank_accounts')->insert(array_merge(
            $request->only(['iban', 'account_holder', 'bank_name']),
            [
                'supplier_id' => $supplier->id,
                'is_primary'  => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]
        ));

        return back()->with('success', 'Bank account added.');
    }

    public function deleteBankAccount($id)
    {
        $supplier = $this->supplier();
        DB::table('supplier_bank_accounts')
            ->where('id', $id)
            ->where('supplier_id', $supplier->id)
            ->delete();

        return back()->with('success', 'Bank account removed.');
    }
}
