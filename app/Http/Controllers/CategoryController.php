<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Show the detail for a category.
     *
     * @param string $category
     * @return \Illuminate\View\View
     */
    public function detail($category)
    {
        // For now, just pass category name to the view
        return view('category.detail', ['category' => $category]);
    }
}
