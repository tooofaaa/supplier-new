<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    private function getSupplier()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->first();
    }

    public function index()
    {
        $supplier    = $this->getSupplier();
        $bankAccounts = $supplier
            ? DB::table('supplier_bank_accounts')->where('supplier_id', $supplier->id)->get()
            : [];
        $documents   = $supplier
            ? DB::table('supplier_documents')->where('supplier_id', $supplier->id)->get()
            : [];

        return Inertia::render('Onboarding/Wizard', compact('supplier', 'bankAccounts', 'documents'));
    }

    public function saveStep(Request $request, $step)
    {
        $supplier = $this->getSupplier();

        if ($step == 1) {
            $data = $request->validate([
                'supplier_name' => 'required|string|max:255',
                'cr_number'     => 'required|digits:10',
                'vat_number'    => 'required|digits:15',
                'address'       => 'required|string',
            ]);
            DB::table('suppliers')
                ->where('id', $supplier->id)
                ->update(array_merge($data, ['updated_at' => now()]));

        } elseif ($step == 2) {
            $data = $request->validate([
                'name'        => 'required|string|max:255',
                'phone'       => 'required|string',
                'website_url' => 'nullable|url',
            ]);
            DB::table('suppliers')
                ->where('id', $supplier->id)
                ->update(array_merge($data, ['updated_at' => now()]));

        } elseif ($step == 3) {
            // Handle document uploads
            foreach ($request->file() ?? [] as $type => $file) {
                $path = $file->store("supplier-docs/{$supplier->id}", 'local');
                DB::table('supplier_documents')->updateOrInsert(
                    ['supplier_id' => $supplier->id, 'document_type' => $type],
                    [
                        'file_path'     => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'uploaded_at'   => now(),
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]
                );
            }

        } elseif ($step == 4) {
            $data = $request->validate([
                'iban'                 => 'required|string|min:24|max:34',
                'account_holder'  => 'required|string',
                'bank_name'            => 'required|string',
            ]);
            DB::table('supplier_bank_accounts')->updateOrInsert(
                ['supplier_id' => $supplier->id, 'is_primary' => 1],
                array_merge($data, [
                    'is_primary' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        return response()->json(['success' => true]);
    }

    public function submit()
    {
        $supplier = $this->getSupplier();
        DB::table('suppliers')->where('id', $supplier->id)->update([
            'onboarding_status' => 'submitted',
            'updated_at'        => now(),
        ]);
        return redirect()->route('dashboard')
            ->with('success', 'Your application has been submitted for review.');
    }
}
