<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RoleAuthController extends Controller
{
    // Landing page to select role
    public function selectRole()
    {
        return view('auth.select-role');
    }

    // Show registration form for a role
    public function showRegisterForm($role)
    {
        // Only redirect if already authenticated with admin or vendor roles
        // Allow user registration even if already logged in as user
        if ($role === 'admin' && Auth::guard('admin')->check()) {
            return redirect('/admin');
        } elseif ($role === 'vendor' && Auth::guard('vendor')->check()) {
            return redirect('/');
        }
        
        if (!in_array($role, ['user', 'vendor', 'admin'])) {
            abort(404);
        }
        return view('auth.register', ['role' => $role]);
    }

    // Handle registration for a role
    public function register(Request $request, $role)
    {
        \Log::info('Register method called for role: ' . $role);
        \Log::info('Request inputs: ', $request->all());

        if (!in_array($role, ['user', 'vendor', 'admin'])) {
            abort(404);
        }

        // Start with base rules
        $rules = [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        // Add name requirement for user and admin
        if ($role === 'user' || $role === 'admin') {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        // Add email validation based on role
        if ($role === 'admin') {
            $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:admins,email'];
        } elseif ($role === 'vendor') {
            $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:vendors,email'];
        } else {
            $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:users,email'];
        }

        if ($role === 'vendor') {
            // Vendor validation rules - handle both minimal and full forms
            // Check if it's the full vendor form or minimal form
            if ($request->has('full_name')) {
                // Full vendor signup form
                $rules['full_name'] = ['required', 'string', 'max:255'];
                $rules['phone'] = ['required', 'string', 'max:15', 'unique:vendors,phone'];
                $rules['address'] = ['required', 'string', 'max:500'];
            } else {
                // Minimal role-based form
                $rules['name'] = ['required', 'string', 'max:255'];
            }
        }

        // Note: Allowing multiple admins for flexibility

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($role === 'vendor') {
            // Create Vendor model record with fields present in the form.
            // Remaining vendor table columns are nullable and will stay null.
            $vendorData = [
                'full_name' => $request->name ?? $request->full_name, // Handle both name and full_name
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_verified' => false, // Default to false
            ];
            
            // Add optional fields if present
            if ($request->phone) {
                $vendorData['phone'] = $request->phone;
            }
            if ($request->address) {
                $vendorData['address'] = $request->address;
            }
            
            try {
                $vendor = \App\Models\Vendor::create($vendorData);
                // Login vendor using vendor guard
                Auth::guard('vendor')->login($vendor);
                // Set session variables required by vendor middleware and controllers
                $request->session()->put('vendorlogin', true);
                $request->session()->put('vendorId', $vendor->v_id);
                // Redirect vendor to vendor dashboard after successful registration
                return redirect('/vendor')->with('success','Registration successful! Your account is pending admin verification.');
            } catch (\Exception $e) {
                \Log::error('Vendor Registration Exception: '.$e->getMessage());
                return redirect()->back()->with('error', 'Registration failed due to a server error. Please try again later.')->withInput();
            }
        } elseif ($role === 'admin') {
            // Create Admin model record
            $adminData = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ];

            $admin = \App\Models\Admin::create($adminData);

            // Login admin using admin guard
            Auth::guard('admin')->login($admin);

            return redirect('/admin');
        } else {
            // For user create User model
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ];

            $user = User::create($userData);

            Auth::login($user);

            return redirect('/');
        }
    }

    // Show login form for a role
    public function showLoginForm($role)
    {
        // Only redirect if already authenticated with admin or vendor roles
        // Allow user login page access even if already logged in as user
        if ($role === 'admin' && Auth::guard('admin')->check()) {
            return redirect('/admin');
        } elseif ($role === 'vendor' && Auth::guard('vendor')->check()) {
            return redirect('/');
        }
        
        if (!in_array($role, ['user', 'vendor', 'admin'])) {
            abort(404);
        }
        return view('auth.login', ['role' => $role]);
    }

    // Handle login for a role
    public function login(Request $request, $role)
    {
        if (!in_array($role, ['user', 'vendor', 'admin'])) {
            abort(404);
        }

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($role === 'vendor') {
            // Vendor authentication uses vendor guard and vendors table
            $credentials = $request->only('email', 'password');
            
            if (Auth::guard('vendor')->attempt($credentials, $request->filled('remember'))) {
                $vendor = Auth::guard('vendor')->user();
                $request->session()->regenerate();
                
                // Set session variables required by vendor middleware
                $request->session()->put('vendorlogin', true);
                $request->session()->put('vendorId', $vendor->v_id);
                
                return redirect('/vendor');
            }
        } elseif ($role === 'admin') {
            // Admin authentication uses admin guard and admins table
            $credentials = $request->only('email', 'password');

            if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
                $request->session()->regenerate();
                return redirect('/admin');
            }
        } else {
            // User authentication uses default guard and users table
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials, $request->filled('remember'))) {
                $request->session()->regenerate();
                return redirect('/');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    // Logout for all roles
    public function logout(Request $request)
    {
        \Log::info('Logout method called');
        
        // Logout from all possible guards
        Auth::guard('admin')->logout();
        Auth::guard('vendor')->logout();
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        \Log::info('Logout completed, redirecting to home');
        return redirect('/');
    }

    // Dashboard
    public function dashboard()
    {
        $banner = Banner::orderBy('b_id', 'asc')->get();
        
        $products = Product::orderBy('p_id', 'desc')->take(8)->get();

        $electronics = Category::where('c_name', 'electronics')->with('products')->get();

        // Get recently viewed products from session
        $recentIds = session('recently_viewed', []);
        $recent = Product::whereIn('p_id', $recentIds)->get();

        return view('home', compact('banner', 'products', 'electronics', 'recent'));
    }
}
