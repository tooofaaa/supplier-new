<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CategoryController extends Controller
{
    private function supplierId()
    {
        return DB::table('suppliers')->where('portal_user_id', auth()->id())->value('id');
    }

    public function index()
    {
        $categories = DB::table('categories')
            ->orderBy('sort_order')
            ->orderBy('name_en')
            ->get();

        return Inertia::render('Categories/Index', compact('categories'));
    }

    public function create()
    {
        return Inertia::render('Categories/Form', [
            'category'   => null,
            'categories' => DB::table('categories')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en'   => 'required|string|max:100',
            'name_ar'   => 'nullable|string|max:100',
            'parent_id' => 'nullable|integer',
        ]);

        DB::table('categories')->insert([
            'name_en'    => $request->name_en,
            'name_ar'    => $request->name_ar,
            'parent_id'  => $request->parent_id,
            'sort_order' => $request->input('sort_order', 0),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    public function edit($id)
    {
        $category   = DB::table('categories')->find($id);
        $categories = DB::table('categories')->where('id', '!=', $id)->get();

        return Inertia::render('Categories/Form', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        DB::table('categories')->where('id', $id)->update([
            'name_en'    => $request->name_en,
            'name_ar'    => $request->name_ar,
            'parent_id'  => $request->parent_id,
            'updated_at' => now(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    public function destroy($id)
    {
        DB::table('categories')->where('id', $id)->delete();
        return redirect()->route('categories.index');
    }

    public function reorder(Request $request)
    {
        foreach ($request->input('order', []) as $item) {
            DB::table('categories')
                ->where('id', $item['id'])
                ->update(['sort_order' => $item['order'], 'updated_at' => now()]);
        }
        return response()->json(['success' => true]);
    }
}
