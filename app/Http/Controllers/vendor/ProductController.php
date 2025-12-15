<?php

namespace App\Http\Controllers\vendor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\Product;




class ProductController extends Controller
{

   
// ****************************************************************************************************
  
//   
     public function addproduct(){
     $category = category::all();
     return view('vendor/add-product' , compact('category'));

    }


       public function createproduct(Request $request){
        // Validate the request data
        $request->validate([
            "p_name" => "required",
            "p_price" => "required|numeric",
            "p_stock" => "required",
            "p_description" => "required",
            "p_image" => "required",

        ]);
        // Create a new product instance
        Product::create([
            "v_id" => session('vendorId'),
            "p_name" => $request->p_name,
            "c_id" => $request->c_id,
            "p_price" => $request->p_price,
            "p_stock" => $request->p_stock,
            "p_description" => $request->p_description,
            "p_image" => $request->file('p_image')->store('product_images', 'public'),

         ]);
        return redirect('vendor/add-product')->with("success","Product added successfully");

       

    }


// ****************************************************************************************************
  

    public function viewproduct(){
        $products = Product::all();

        return view('vendor/view-product' , compact('products'));
    }


// ****************************************************************************************************
  
//   

    public function editproduct($p_id){
        $product = Product::find($p_id);
     $category = category::all();

        return view('vendor/edit-product' , compact('product','category'));
    }

     public function updateproduct(Request $request, $p_id){
       
        $product = Product::find($p_id);

        $image = $product->p_image;
        if($request->hasFile('p_image')){
            $image = $request->file('p_image')->store('product_images', 'public');
        }
        $product -> update([
            "p_name" => $request->p_name,
            "p_price" => $request->p_price,
            "c_id" => $request->c_id,
            "p_stock" => $request->p_stock,
            "p_description" => $request->p_description,
            "p_image" => $image,
        ]);

        return redirect('vendor/view-product')->with("success","Product updated successfully");

    }

    
    public function deleteproduct($p_id){
        $product = Product::find($p_id);
        if ($product) {
            $product->delete();
            return redirect('vendor/view-product')->with("success","Product deleted successfully");
        } else {
            return redirect('vendor/view-product')->with("error","Product not found");
        }
    }
}
