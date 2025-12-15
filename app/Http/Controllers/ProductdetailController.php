<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductdetailController extends Controller
{
    public function detail($category, $sub_category, $product_detail)
    {
        $product = Product::where('p_name', $product_detail)->firstOrFail();

        // Track recently viewed products in session
        $recentlyViewed = session('recently_viewed', []);
        
        // Add current product to recently viewed if not already there
        if (!in_array($product->p_id, $recentlyViewed)) {
            array_unshift($recentlyViewed, $product->p_id);
            // Keep only last 8 products
            $recentlyViewed = array_slice($recentlyViewed, 0, 8);
            session(['recently_viewed' => $recentlyViewed]);
        }

        return view('productdetail', ['product_detail' => $product]);
    }
}
