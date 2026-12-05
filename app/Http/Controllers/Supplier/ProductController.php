<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ProductController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index(Request $request)
    {
        $supplierId = $this->supplierId();

        $products = DB::table('products')
            ->where('supplier_id', $supplierId)
            ->whereNull('deleted_at')
            ->when($request->search, fn ($q, $s) => $q->where('name_en', 'like', "%$s%")
                ->orWhere('sku', 'like', "%$s%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $categories = DB::table('categories')->orderBy('name_en')->get();

        return Inertia::render('Products/Index', [
            'products'   => $products,
            'categories' => $categories,
            'filters'    => $request->only(['search', 'status']),
        ]);
    }

    public function create()
    {
        $categories = DB::table('categories')->orderBy('name_en')->get();
        return Inertia::render('Products/Create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $supplierId = $this->supplierId();

        $validated = $request->validate([
            'name_en'          => 'required|string|max:255',
            'name_ar'          => 'nullable|string|max:255',
            'description_en'   => 'nullable|string',
            'sku'              => 'required|string|max:100',
            'price'            => 'required|numeric|min:0',
            'stock_qty'        => 'required|integer|min:0',
            'min_stock_alert'  => 'nullable|integer|min:0',
            'category_id'      => 'nullable|integer',
            'unit_of_measure'  => 'nullable|string|max:50',
        ]);

        $id = DB::table('products')->insertGetId(array_merge($validated, [
            'supplier_id' => $supplierId,
            'status'      => 'active',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]));

        return redirect()->route('products.show', $id)->with('success', 'Product created.');
    }

    public function show($id)
    {
        $supplierId = $this->supplierId();
        $product    = DB::table('products')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->firstOrFail();

        $variants   = DB::table('product_variants')->where('product_id', $id)->get();
        $categories = DB::table('categories')->orderBy('name_en')->get();

        return Inertia::render('Products/Show', compact('product', 'variants', 'categories'));
    }

    public function edit($id)
    {
        $supplierId = $this->supplierId();
        $product    = DB::table('products')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->firstOrFail();

        $categories = DB::table('categories')->orderBy('name_en')->get();
        return Inertia::render('Products/Edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $supplierId = $this->supplierId();

        DB::table('products')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->update(array_merge(
                $request->only([
                    'name_en', 'name_ar', 'description_en', 'price',
                    'stock_qty', 'min_stock_alert', 'unit_of_measure', 'category_id',
                ]),
                ['updated_at' => now()]
            ));

        return redirect()->route('products.show', $id)->with('success', 'Product updated.');
    }

    public function destroy($id)
    {
        $supplierId = $this->supplierId();
        DB::table('products')
            ->where('id', $id)
            ->where('supplier_id', $supplierId)
            ->update(['deleted_at' => now(), 'updated_at' => now()]);

        return redirect()->route('products.index')->with('success', 'Product archived.');
    }

    public function updateStatus(Request $request, $product)
    {
        $supplierId = $this->supplierId();
        $request->validate(['status' => 'required|in:active,inactive']);

        DB::table('products')
            ->where('id', $product)
            ->where('supplier_id', $supplierId)
            ->update(['status' => $request->status, 'updated_at' => now()]);

        return back()->with('success', 'Status updated.');
    }
}
