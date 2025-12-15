<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function detail($category, $sub_category)
    {
        // Find parent category (like Electronics)
        $parentCategory = Category::where('c_name', $category)->first();
        if (!$parentCategory) {
            abort(404);
        }

        // 🟩 If user clicked "ALL"
        if (strtolower($sub_category) === 'all') {
            // Get IDs of all subcategories of this parent
            $subCategoryIds = Category::where('p_c_id', $parentCategory->c_id)
                ->pluck('c_id')
                ->toArray();

            // Include parent category ID as well
            $allCategoryIds = array_merge([$parentCategory->c_id], $subCategoryIds);

            // Fetch products belonging to any of those categories
            $products = Product::whereIn('c_id', $allCategoryIds)->get();

            return view('subcategory', [
                'subcat' => $parentCategory,
                'products' => $products,
                'isParentCategory' => true
            ]);
        }

        // 🟦 If user clicked a specific subcategory
        $subcat = Category::with('parentCategory', 'products')
            ->where('c_name', $sub_category)
            ->where('p_c_id', $parentCategory->c_id)
            ->first();

        if (!$subcat) {
            abort(404);
        }

        return view('subcategory', [
            'subcat' => $subcat,
            'products' => $subcat->products,
        ]);
    }
}
