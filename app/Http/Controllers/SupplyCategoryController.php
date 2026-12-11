<?php

namespace App\Http\Controllers;

use App\Models\SupplyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupplyCategoryController extends Controller
{
    public function index()
    {
        $categories = SupplyCategory::query()->withCount('supplies')->orderBy('category_name')->get();

        return view('inventory.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:100', 'unique:supply_categories,category_name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        SupplyCategory::create($data);

        return back()->with('success', 'Catalog added.');
    }

    public function update(Request $request, SupplyCategory $category)
    {
        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:100', Rule::unique('supply_categories', 'category_name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $category->update($data);

        return back()->with('success', 'Catalog updated.');
    }

    public function destroy(SupplyCategory $category)
    {
        $used = DB::table('supplies')->where('supply_category_id', $category->id)->exists();
        if ($used) {
            return back()->with('error', 'This catalog contains inventory items and cannot be deleted. Move or remove those items first.');
        }

        $category->delete();

        return back()->with('success', 'Catalog deleted.');
    }
}
