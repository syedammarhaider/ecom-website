<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;

class AdminBannerController extends Controller
{

    public function addbanner(){
        return view('admin/add-banner');
    }

  
     public function createbanner(Request $request){
         $request->validate([
            'banner' => 'required',
            'alt' => 'required',
        ]);
        Banner::create([
            'b_image' => $request->file ('banner')->store('banners', 'public'),
            'b_alt' => $request->input('alt'),
        ]);

        return redirect('admin/add-banner')->with('success', 'Banner Image added successfully!');
        
       
    }
// *************************************************************************
// *************************************************************************
// *************************************************************************
public function viewbanner(){
    $banners = Banner::orderBy('b_id', 'asc')->get();  // Sort banners by b_id in ascending order
    return view('admin.view-banner', compact('banners'));  // Passing 'banners' to the view
}






// *************************************************************************
// *************************************************************************
// *************************************************************************
//  deletecategory


    public function deletebanner($b_id)
{
    $banner = Banner::findOrFail($b_id);
    $banner->delete();

    return redirect('admin/view-banner')->with('success', 'Banner Image deleted successfully!');

}


}
