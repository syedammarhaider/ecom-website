<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;
use App\Models\Order;

class VendorController extends Controller
{

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
 
// signup and register function here

    public function signup(){
        return view('vendor/signup');
    }

    public function register(Request $request){
        \Log::info('Vendor registration attempt.', $request->all());

        // Check if it's coming from the vendor signup form or role-based form
        if ($request->has('full_name')) {
            // From vendor signup form
            \Log::info('Processing vendor signup form');
            $request->validate([
                'full_name'=>'required|string|max:255',
                'phone'=>'required|string|max:15|unique:vendors',
                'email'=>'required|string|email|max:255|unique:vendors',
                'password'=>'required|string|min:8|confirmed',
                'address'=>'required|string|max:500',
            ]) ;

            \Log::info('Vendor validation passed for signup form');

            $vendor = Vendor::create([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'address' => $request->address,
                'is_verified' => false,
            ]);
        } else {
            // From role-based form
            \Log::info('Processing role-based form');
            $request->validate([
                'name'=>'required|string|max:255',
                'email'=>'required|string|email|max:255|unique:vendors',
                'password'=>'required|string|min:8|confirmed',
            ]) ;

            $vendor = Vendor::create([
                'full_name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'is_verified' => false,
            ]);
        }

        \Log::info('Vendor created', ['vendor_id' => $vendor->v_id]);

        // Login the vendor after registration
        auth()->guard('vendor')->login($vendor);

        // Set session variables required by middleware and controllers
        $request->session()->put('vendorlogin', true);
        $request->session()->put('vendorId', $vendor->v_id);

        $request->session()->regenerate(); // Add session regeneration after login

        \Log::info('Vendor logged in', ['vendor_id' => $vendor->v_id]);

        return redirect('/vendor')->with('success','Registration successful! Your account is pending admin verification.');
    }

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
  
//   login function here

public function login()
{
    // Debug: Check if vendor is still authenticated
    \Log::info('Vendor login page accessed', [
        'vendor_guard_check' => auth()->guard('vendor')->check(),
        'vendor_session_check' => session('vendorlogin'),
        'vendor_id' => session('vendorId')
    ]);
    
    // Always show the login page - don't redirect authenticated vendors
    // This allows vendors to see the login form even if they're somehow still authenticated
    \Log::info('Returning vendor login view (no redirect check)');
    return view('vendor/login');
}

    public function login_create(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        \Log::info('Vendor login attempt', ['email' => $request->email]);

        if (auth()->guard('vendor')->attempt($credentials, $request->filled('remember'))) {
            $vendor = auth()->guard('vendor')->user();
            \Log::info('Vendor auth successful', ['vendor_id' => $vendor->v_id]);

            // Allow login whether verified or not, only set session and redirect
            $request->session()->put('vendorlogin', true);
            $request->session()->put('vendorId', $vendor->v_id);
            \Log::info('Session variables set', ['vendorlogin' => session('vendorlogin'), 'vendorId' => session('vendorId')]);

            $request->session()->regenerate();
            \Log::info('Session regenerated');
            
            return redirect('/vendor');
        }

        \Log::warning('Vendor login failed', ['email' => $request->email]);

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************

    public function logout()
    {
        // Debug: Check state before logout
        \Log::info('Vendor logout called', [
            'vendor_guard_check' => auth()->guard('vendor')->check(),
            'vendor_session_check' => session('vendorlogin'),
            'vendor_id' => session('vendorId')
        ]);
        
        // Clear all authentication guards
        auth()->guard('vendor')->logout();
        auth()->guard('web')->logout();
        auth()->guard('admin')->logout();
        
        // Clear all session data completely
        session()->flush();
        
        // Debug: Check state after logout
        \Log::info('Vendor logout completed', [
            'vendor_guard_check' => auth()->guard('vendor')->check(),
            'vendor_session_check' => session('vendorlogin'),
            'vendor_id' => session('vendorId')
        ]);
        
        // Invalidate and regenerate session
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        // Redirect to home page like user and admin logout
        return redirect('/');
    }

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************

public function forget()
{
    return view('vendor/forget');
}

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
   
  public function index() {
    $vendorId = session('vendorId');
    $vendor = Vendor::find($vendorId);

    $orders = Order::whereHas('order_items', fn($q) => 
        $q->whereHas('product', fn($sq) => $sq->where('v_id', $vendorId))
    )->with(['user', 'billing', 'order_items.product'])->get();

    $lastFiveOrders = $orders->take(-5)->reverse();

    $allorders = Order::whereHas('order_items', fn($q) => 
        $q->whereHas('product', fn($sq) => $sq->where('v_id', $vendorId))
    )->get();

    $totalOrders = $allorders->count();
    $totalSales = $allorders->sum('total');
    $pendingOrders = $allorders->where('status', 'pending')->count();

    return view('vendor.index', compact('orders', 'lastFiveOrders', 'allorders', 'totalOrders', 'totalSales', 'pendingOrders', 'vendor'));
}

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
    public function orders(){
        $vendorId = session('vendorId');
        $orders = Order::whereHas('order_items', function ($query) use ($vendorId) {
            $query->whereHas('product', function ($subQuery) use ($vendorId) {
                $subQuery->where('v_id', $vendorId);
            });
        })->with(['user', 'billing', 'order_items.product'])->get();
        return view('vendor/orders', compact('orders'));
    }
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************




    public function orderdetail($order_id){

        $vendorId = session('vendorId');
        $order = Order::with(['billing'])->findOrFail($order_id);
        $orderItem = $order->order_items()->whereHas('product', function ($query) use ($vendorId) {
            $query->where('v_id', $vendorId);
        })
        ->with(['product'])
        ->get();

        return view('vendor/order-detail', compact('order', 'orderItem'));
    }

// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************

    public function users(){
        return view('vendor/users');

    }
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************

    public function profile(){
        $v_id = session('vendorId');
        $vendor = vendor::find($v_id);
        return view('vendor/profile' , compact('vendor'));
    }

    
    public function updateprofile(Request $request) {
        $v_id = session('vendorId');
        $vendor = vendor::findOrFail($v_id);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:vendors,email,'.$v_id.',v_id',
            'address' => 'required|string|max:500',
            'id_number' => 'required|string|max:50',
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|string|in:Solo,Partnership,Corporation',
            'gst_number' => 'required|string|max:50',
            'business_category' => 'required|string|max:255',
            'bank_account_number' => 'required|string|max:50',
            'payment_method' => 'required|string|in:PayPal,Bank Account,E-Wallet',
            'p_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = [
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'id_number' => $request->id_number,
            'business_name' => $request->business_name,
            'business_type' => $request->business_type,
            'gst_number' => $request->gst_number,
            'business_category' => $request->business_category,
            'bank_account_no' => $request->bank_account_number, // Note the field name change here
            'payment_method' => $request->payment_method,
        ];

       if (($file = $request->file('p_image')) || $request->filled('delete_image')) {
    if ($vendor->image && file_exists(storage_path("app/public/{$vendor->image}"))) {
        unlink(storage_path("app/public/{$vendor->image}"));
    }
    $data['image'] = $file ? $file->store('vendors', 'public') : null;
}


        $vendor->update($data);

        return redirect('vendor/profile')->with('success','Profile updated successfully.');

    
    }
 // ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
// ****************************************************************************************************
 public function processing($id){
$order = Order::findOrFail($id);
$order->status = 'Processing';
$order->save();
return redirect()->back()->with('success','Order status in processing.');

}

 public function ontheway($id){
$order = Order::findOrFail($id);
$order->status = 'Shipped';
$order->save();
return redirect()->back()->with('success','Order status set to shipped.');

}

public function delivered($id){
$order = Order::findOrFail($id);
$order->status = 'Delivered';
$order->save();
return redirect()->back()->with('success','Order status in delivered.');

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

}