<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;

class AdminCategoryController extends Controller
{

    public function addcategory(){
        $category = Category:: where('p_c_id',0)->get();
        return view('admin/add-category',compact('category'));
    }

  
     public function createcategory(Request $request){
        // Validate the incoming request data
         $request->validate([
            'c_name' => 'required|string|max:255',
            'c_commission' => 'required|numeric|min:0',
        ]);
        // Create a new category record
        Category::create([
            'p_c_id' => $request->input('p_c_id'),
            'c_name' => $request->input('c_name'),
            'c_commission' => $request->input('c_commission'),
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Category added successfully!');
        
       
    }
// *************************************************************************
// *************************************************************************
// *************************************************************************

    public function viewcategory(){
        $category = Category::all();
        return view('admin/view-category',compact('category'));
    }


// *************************************************************************
// *************************************************************************
// *************************************************************************
      public function editcategory($c_id){
        $category = Category::find($c_id);
        $p_category = Category:: where('p_c_id',0)->get();

        return view('admin/edit-category',compact('category','p_category'));
    }



     public function updatecategory(Request $request, $c_id)
{
    $category = Category::findOrFail($c_id);

    $request->validate([
        'c_name' => 'required|string|max:255',
        'c_commission' => 'required|numeric|min:0',
    ]);

    // Update the existing category record
    $category->update([
        'p_c_id' => $request->input('p_c_id'),
        'c_name' => $request->input('c_name'),
        'c_commission' => $request->input('c_commission'),
    ]);

    return redirect('admin/view-category')->with('success', 'Category updated successfully!');
}



// *************************************************************************
// *************************************************************************
// *************************************************************************
//  deletecategory


    public function deletecategory($c_id)
{
    $category = Category::findOrFail($c_id);
    $category->delete();

    return redirect('admin/view-category')->with('success', 'Category deleted successfully!');

}


}