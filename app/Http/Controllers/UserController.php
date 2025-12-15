<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Billing;
use App\Models\Order;
use App\Models\UserStatusLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Twilio\Rest\Client;


class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->only('toggleBlock');
    }


    // Views
    public function register() { return view('register'); }
 
    // Removed duplicate register method causing fatal error previously

    // Removed duplicate login method causing redeclaration error


    public function login_create(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();

            if ($user->is_login) {
                $request->session()->regenerate();
                return redirect()->route('user.index', $user->user_id);
            } else {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is blocked.']);
            }
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function login() { return view('login'); }
    public function login1() { return view('login1'); }
    public function index($user_id = null) 
    {
        $user = auth()->user();
        $billing = $user ? \App\Models\Billing::where('user_id', $user->id)->latest()->first() : null;
        $orders = $user ? \App\Models\Order::where('user_id', $user->id)->latest()->get() : collect();

        return view('user.index', compact('user', 'billing', 'orders'));
    }
    public function history()
    {
        return view('user.order-history');
    }
    public function settings()
    {
        $user = auth()->user();
        $billing = $user ? \App\Models\Billing::where('user_id', $user->id)->latest()->first() : null;

        $countries = [
            'AF' => 'Afghanistan', 'AL' => 'Albania', 'DZ' => 'Algeria', 'AS' => 'American Samoa',
            'AD' => 'Andorra', 'AO' => 'Angola', 'AI' => 'Anguilla', 'AG' => 'Antigua & Barbuda',
            'AZ' => 'Azerbaijan', 'BS' => 'Bahamas', 'BH' => 'Bahrain', 'BD' => 'Bangladesh',
            'BB' => 'Barbados', 'BY' => 'Belarus', 'BE' => 'Belgium', 'BZ' => 'Belize',
            'BJ' => 'Benin', 'BM' => 'Bermuda', 'BT' => 'Bhutan', 'BO' => 'Bolivia',
            'BA' => 'Bosnia & Herzegovina', 'BW' => 'Botswana', 'BR' => 'Brazil', 'BN' => 'Brunei',
            'BG' => 'Bulgaria', 'BF' => 'Burkina Faso', 'BI' => 'Burundi', 'KH' => 'Cambodia',
            'CM' => 'Cameroon', 'CA' => 'Canada', 'CV' => 'Cape Verde', 'KY' => 'Cayman Islands',
            'CF' => 'Central African Republic', 'TD' => 'Chad', 'CL' => 'Chile', 'CN' => 'China',
            'CO' => 'Colombia', 'KM' => 'Comoros', 'CG' => 'Congo', 'CR' => 'Costa Rica',
            'HR' => 'Croatia', 'CU' => 'Cuba', 'CY' => 'Cyprus', 'CZ' => 'Czech Republic',
            'DK' => 'Denmark', 'DJ' => 'Djibouti', 'DM' => 'Dominica', 'DO' => 'Dominican Republic',
            'EC' => 'Ecuador', 'EG' => 'Egypt', 'SV' => 'El Salvador', 'GQ' => 'Equatorial Guinea',
            'ER' => 'Eritrea', 'EE' => 'Estonia', 'ET' => 'Ethiopia', 'FJ' => 'Fiji',
            'FI' => 'Finland', 'FR' => 'France', 'GA' => 'Gabon', 'GM' => 'Gambia',
            'GE' => 'Georgia', 'DE' => 'Germany', 'GH' => 'Ghana', 'GR' => 'Greece',
            'GD' => 'Grenada', 'GT' => 'Guatemala', 'GN' => 'Guinea', 'GW' => 'Guinea-Bissau',
            'GY' => 'Guyana', 'HT' => 'Haiti', 'HN' => 'Honduras', 'HU' => 'Hungary',
            'IS' => 'Iceland', 'IN' => 'India', 'ID' => 'Indonesia', 'IR' => 'Iran',
            'IQ' => 'Iraq', 'IE' => 'Ireland', 'IL' => 'Israel', 'IT' => 'Italy',
            'JM' => 'Jamaica', 'JP' => 'Japan', 'JO' => 'Jordan', 'KZ' => 'Kazakhstan',
            'KE' => 'Kenya', 'KI' => 'Kiribati', 'KW' => 'Kuwait', 'KG' => 'Kyrgyzstan',
            'LA' => 'Laos', 'LV' => 'Latvia', 'LB' => 'Lebanon', 'LS' => 'Lesotho',
            'LR' => 'Liberia', 'LY' => 'Libya', 'LI' => 'Liechtenstein', 'LT' => 'Lithuania',
            'LU' => 'Luxembourg', 'MK' => 'North Macedonia', 'MG' => 'Madagascar', 'MW' => 'Malawi',
            'MY' => 'Malaysia', 'MV' => 'Maldives', 'ML' => 'Mali', 'MT' => 'Malta',
            'MH' => 'Marshall Islands', 'MR' => 'Mauritania', 'MU' => 'Mauritius', 'MX' => 'Mexico',
            'FM' => 'Micronesia', 'MD' => 'Moldova', 'MC' => 'Monaco', 'MN' => 'Mongolia',
            'ME' => 'Montenegro', 'MA' => 'Morocco', 'MZ' => 'Mozambique', 'MM' => 'Myanmar',
            'NA' => 'Namibia', 'NR' => 'Nauru', 'NP' => 'Nepal', 'NL' => 'Netherlands',
            'NZ' => 'New Zealand', 'NI' => 'Nicaragua', 'NE' => 'Niger', 'NG' => 'Nigeria',
            'NO' => 'Norway', 'OM' => 'Oman', 'PK' => 'Pakistan', 'PW' => 'Palau',
            'PA' => 'Panama', 'PG' => 'Papua New Guinea', 'PY' => 'Paraguay', 'PE' => 'Peru',
            'PH' => 'Philippines', 'PL' => 'Poland', 'PT' => 'Portugal', 'QA' => 'Qatar',
            'RO' => 'Romania', 'RU' => 'Russia', 'RW' => 'Rwanda', 'KN' => 'Saint Kitts & Nevis',
            'LC' => 'Saint Lucia', 'VC' => 'Saint Vincent & Grenadines', 'WS' => 'Samoa',
            'SM' => 'San Marino', 'ST' => 'Sao Tome & Principe', 'SA' => 'Saudi Arabia',
            'SN' => 'Senegal', 'RS' => 'Serbia', 'SC' => 'Seychelles', 'SL' => 'Sierra Leone',
            'SG' => 'Singapore', 'SK' => 'Slovakia', 'SI' => 'Slovenia', 'SB' => 'Solomon Islands',
            'SO' => 'Somalia', 'ZA' => 'South Africa', 'KR' => 'South Korea', 'ES' => 'Spain',
            'LK' => 'Sri Lanka', 'SD' => 'Sudan', 'SR' => 'Suriname', 'SE' => 'Sweden',
            'CH' => 'Switzerland', 'SY' => 'Syria', 'TW' => 'Taiwan', 'TJ' => 'Tajikistan',
            'TZ' => 'Tanzania', 'TH' => 'Thailand', 'TL' => 'Timor-Leste', 'TG' => 'Togo',
            'TO' => 'Tonga', 'TT' => 'Trinidad & Tobago', 'TN' => 'Tunisia', 'TR' => 'Turkey',
            'TM' => 'Turkmenistan', 'UG' => 'Uganda', 'UA' => 'Ukraine', 'AE' => 'United Arab Emirates',
            'GB' => 'United Kingdom', 'US' => 'United States', 'UY' => 'Uruguay', 'UZ' => 'Uzbekistan',
            'VU' => 'Vanuatu', 'VE' => 'Venezuela', 'VN' => 'Vietnam', 'YE' => 'Yemen',
            'ZM' => 'Zambia', 'ZW' => 'Zimbabwe'
        ];

        return view('user.settings', compact('user', 'billing', 'countries'));
    }

    public function detail($order_id)
    {
        $user = auth()->user();
        $billing = Billing::where('user_id', $user->user_id)->first();
        $order = Order::with('items')->where('user_id', $user->user_id)->where('order_id', $order_id)->first();
        return view('user.detail', compact('billing','order','user'));
    }

    // The OTP related methods (checkPhone, submitPhoneAndBilling, verifyOtp,
    // authenticationVerifyOtp and sendOtp) are removed as OTP is no longer used.

    // Check if phone exists (for guest checkout)
    public function checkPhone(Request $request)
    {
        $request->validate(['phone' => 'required|string']);
        
        $exists = User::where('phone', $request->phone)->exists() || 
                 Billing::where('phone', $request->phone)->exists();
        
        return response()->json([
            'exists' => $exists,
            'message' => $exists ? 'This phone number is already registered.' : ''
        ]);
    }

    // Submit phone and billing info and send OTP via email
    public function submitPhoneAndBilling(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|string|max:20',
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'pincode' => 'required|string|max:20',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'country' => 'required|string|max:255',
                'address' => 'required|string|max:500',
            ]);

            // Store billing info in session
            session(['billing_info' => $request->all()]);
            
            // Generate OTP
            $otp = rand(1000, 9999);
            session(['otp' => $otp, 'otp_email' => $request->email]);
            
            // Send OTP via email
            try {
                \Illuminate\Support\Facades\Mail::raw("Your OTP for checkout verification is: $otp", function($message) use ($request) {
                    $message->to($request->email)
                            ->subject('Checkout OTP Verification');
                });
                
                return response()->json([
                    'success' => true,
                    'otp_sent' => true,
                    'message' => 'OTP sent to your email address'
                ]);
            } catch (\Exception $e) {
                \Log::error("Failed to send OTP email: " . $e->getMessage());
                \Log::info("OTP for {$request->email}: {$otp} (Email failed, check Laravel logs for OTP)");
                
                return response()->json([
                    'success' => true,
                    'otp_sent' => true,
                    'message' => 'OTP generated (check logs for testing)'
                ]);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Please fill in all required fields correctly',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error("Submit billing error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Server error. Please try again.'
            ], 500);
        }
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:4'
        ]);

        $storedOtp = session('otp');
        $otpEmail = session('otp_email');
        
        if ($request->otp == $storedOtp) {
            // OTP verified, save billing info
            $billingData = session('billing_info');
            if ($billingData) {
                // Save to billing table or update existing
                if (auth()->check()) {
                    Billing::updateOrCreate(
                        ['user_id' => auth()->id()],
                        $billingData
                    );
                }
            }
            
            // Clear OTP from session
            session()->forget(['otp', 'otp_email', 'billing_info']);
            
            return response()->json([
                'verified' => true,
                'message' => 'OTP verified successfully'
            ]);
        }
        
        return response()->json([
            'verified' => false,
            'message' => 'Incorrect OTP'
        ]);
    }


    // Update settings
    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->withErrors(['auth' => 'User not authenticated.']);
        }

        $request->validate([
            'full_name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|unique:users,phone,' . $user->id,
            'country' => 'required|string',
            'pincode' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'address' => 'required|string'
        ]);

        // Update User model fields
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        // Update or create Billing record
        Billing::updateOrCreate(
            ['user_id' => $user->id],
            $request->only(['full_name', 'email', 'country', 'pincode', 'city', 'state', 'address'])
        );

        return redirect()->back()->with('success','Settings updated successfully');
    }

    // Get billing info
    public function getBillingInfo()
    {
        $user = auth()->user();
        if (!$user) return response()->json(['error'=>'User not logged in'],401);
        return response()->json(['success'=>true,'data'=>$user->billing ?: null]);
    }

    private function sendOtp($phone, $otp)
    {
        // Normalize phone number for Pakistan
        if (str_starts_with($phone, '+')) {
            // Already has +
        } elseif (str_starts_with($phone, '92')) {
            $phone = '+' . $phone;
        } elseif (str_starts_with($phone, '0')) {
            $phone = '+92' . substr($phone, 1);
        } else {
            // Assume 10 digits, add +92
            $phone = '+92' . $phone;
        }

        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $from = env('TWILIO_FROM');

        if (!$sid || !$token || !$from) {
            \Log::info("OTP for {$phone}: {$otp} (Twilio credentials not set, OTP logged for testing)");
            return;
        }

        try {
            $client = new Client($sid, $token);
            $client->messages->create($phone, [
                'from' => $from,
                'body' => "Your OTP is: $otp"
            ]);
        } catch (\Exception $e) {
            \Log::error("Failed to send OTP to {$phone}: " . $e->getMessage());
            \Log::info("OTP for {$phone}: {$otp} (SMS failed, check Laravel logs for OTP)");
        }
    }

    public function toggleBlock(Request $request, $action, $userId)
    {
        $user = User::findOrFail($userId);

        if ($action === 'block') {
            $user->is_login = 0;
            $status = 'Blocked';
            $message = 'User has been blocked successfully.';
        } elseif ($action === 'unblock') {
            $user->is_login = 1;
            $status = 'Active';
            $message = 'User has been unblocked successfully.';
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid action.']);
        }

        $user->save();

        $log = UserStatusLog::create([
            'user_id' => $user->user_id,
            'status' => $status,
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
            'status' => $status,
            'badge_class' => $status === 'Active' ? 'bg-success' : 'bg-danger',
            'status_changed_at' => $log->created_at?->toIso8601String(),
            'status_changed_at_human' => $log->created_at?->diffForHumans(),
        ]);
    }

}
