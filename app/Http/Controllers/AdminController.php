<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\vendor;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function login(){
        return view('admin/login');
    }

    public function login_submit(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/admin');
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ])->onlyInput('email');
    }

    public function index(){
        return view('admin/index');
    }

    public function addcategory(){
        return view('admin/add-category');
    }

    public function viewcategory(){
        return view('admin/view-category');
    }

    public function editcategory(){
        return view('admin/edit-category');
    }

    public function orders(){
        return view('admin/orders');
    }

    public function orderdetail($id){

        $order = Order::with('billing', 'items', 'user')->findOrFail($id);

        return view('admin/order-detail', compact('order'));
    }

    public function users(){
        return view('admin/users');

    }

    public function vendors(){
        $vendors = vendor::all();
        return view('admin/vendors', compact('vendors'));
    }

    public function verify($id){
        $vendor = vendor::findOrFail($id);
        $vendor->is_verified = true;
        $vendor->save();
        return redirect()->back()->with('success','Vendor verified successfully.');
    }

    public function unverify($id){
        $vendor = vendor::findOrFail($id);
        $vendor->is_verified = false;
        $vendor->save();
        return redirect()->back()->with('success','Vendor unverified successfully.');
    }

    public function toggleBlock(Request $request, $action, $userId)
    {
        $user = \App\Models\User::findOrFail($userId);

        if ($action === 'block') {
            $user->is_verified = 0;
            $user->is_login = 0;
            $message = 'User has been blocked successfully.';
        } elseif ($action === 'unblock') {
            $user->is_login = 1;
            $message = 'User has been unblocked successfully.';
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid action.']);
        }

        $user->save();

        return response()->json(['success' => true, 'message' => $message]);
    }

}

?>
