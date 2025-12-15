@php
    use App\Models\Category;
    use Illuminate\Support\Facades\Session;

    $category = Category::where('p_c_id', 0)->get();
    $cart = Session::has('cart') ? Session::get('cart') : [];
    $cartCount = is_array($cart) ? count($cart) : 0;
    $user    = auth()->user() ?? \App\Models\User::find(session('user_id'));
    $billing = null;
    $orders = collect(); // Initialize as empty collection
    
    // Debug vendor authentication
    $vendorAuthCheck = Auth::guard('vendor')->check();
    $vendorSessionCheck = session('vendorlogin');
    \Log::info('Header auth check', [
        'vendor_guard_check' => $vendorAuthCheck,
        'vendor_session_check' => $vendorSessionCheck,
        'vendor_id' => session('vendorId'),
        'authenticated_vendor' => Auth::guard('vendor')->user()
    ]);
    
  if($user){
    $billing =\App\Models\Billing::where('user_id', $user->user_id)->latest()->first();
    $orders = \App\Models\Order::where('user_id', $user->user_id)->latest()->get();
  }
@endphp


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('title')

    <!-- Bootstrap 5.3 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Inter:wght@500;600;700&display=swap');

        :root {
            --bg: #0a0a15;
            --card: #151525;
            --text: #f0f0ff;
            --accent: #7c3aed;
            --border: #2a2a40;
            --glow: 0 0 15px rgba(124, 58, 237, 0.6);
        }

        * { transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1); }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* ==================== NEON GLOW NAVBAR ==================== */
        .main-navbar {
            background: linear-gradient(135deg, rgba(21, 21, 37, 0.95), rgba(10, 10, 21, 0.95));
            border-bottom: 1px solid var(--border);
            padding: 0.9rem 0;
            position: sticky;
            top: 0;
            z-index: 1050;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        /* Brand - Futuristic */
        .brand {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #ff6b6b, #feca57, #48dbfb, #10ac84, #5f27cd, #ff9ff3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
            animation: brandGlow 3s infinite alternate;
        }
        @keyframes brandGlow {
            0% { text-shadow: 0 0 10px rgba(255, 255, 255, 0.3); }
            100% { text-shadow: 0 0 20px rgba(124, 58, 237, 0.8), 0 0 30px rgba(124, 58, 237, 0.5); }
        }
        .brand svg {
            fill: url(#gradient);
            filter: drop-shadow(0 0 8px #7c3aed);
            animation: iconPulse 2s infinite;
        }
        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Search - Glowing Input */
        .search-box {
            max-width: 320px;
            flex: 1;
            position: relative;
        }
        .search-box input {
            background: rgba(30, 30, 50, 0.7);
            border: 1.5px solid transparent;
            color: #fff;
            border-radius: 50px;
            padding: 0.6rem 1.2rem;
            font-size: 0.95rem;
            backdrop-filter: blur(8px);
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.3);
        }
        .search-box input:focus {
            border-color: #7c3aed;
            box-shadow: var(--glow), inset 0 2px 8px rgba(0,0,0,0.3);
            background: rgba(30, 30, 50, 0.9);
        }
        .search-box button {
            background: linear-gradient(135deg, #7c3aed, #5f27cd);
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.3rem;
            color: white;
            font-weight: 700;
            box-shadow: var(--glow);
            position: relative;
            overflow: hidden;
        }
        .search-box button::after {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            width: 0; height: 0;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .search-box button:active::after {
            width: 200px; height: 200px;
        }

        /* Action Buttons - Rainbow Sweep + Icons */
        .action-btn {
            position: relative;
            overflow: hidden;
            border-radius: 50px;
            padding: 0.55rem 1.1rem;
            font-weight: 600;
            font-size: 0.88rem;
            color: white;
            background: linear-gradient(145deg, #1e1e30, #2a2a40);
            border: 1.5px solid #3a3a50;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .action-btn i { font-size: 1.1rem; }
        .action-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -150%;
            width: 300%;
            height: 100%;
            background: linear-gradient(90deg,
                #ff6b6b, #feca57, #48dbfb, #10ac84, #5f27cd, #ff9ff3, #ff6b6b
            );
            background-size: 200% 100%;
            transition: left 0.7s ease;
            z-index: -1;
            filter: blur(1px);
        }
        .action-btn:hover::before { left: 0; }
        .action-btn:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 12px 30px rgba(124, 58, 237, 0.5);
            border-color: transparent;
        }

        /* Gradient Login / Dashboard - Pulsing */
        .gradient-btn {
            background: linear-gradient(135deg, #a29bfe, #7c3aed);
            border: none;
            border-radius: 50px;
            padding: 0.7rem 1.6rem;
            font-weight: 700;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: var(--glow);
            position: relative;
            overflow: hidden;
            animation: btnPulse 2s infinite;
        }
        @keyframes btnPulse {
            0%, 100% { box-shadow: var(--glow); }
            50% { box-shadow: 0 0 25px rgba(124, 58, 237, 0.8); }
        }
        .gradient-btn:hover {
            background: linear-gradient(135deg, #7c3aed, #5f27cd);
            transform: translateY(-4px) scale(1.08);
            box-shadow: 0 0 30px rgba(124, 58, 237, 0.7);
        }

        /* Cart Button - 3D Neon Circle */
        #cart-link {
            width: 56px; height: 56px;
            background: radial-gradient(circle at 30% 30%, #ffb3b3, #c0392b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 8px 25px rgba(192, 57, 43, 0.5), inset 0 2px 8px rgba(255,255,255,0.2);
            position: relative;
            animation: cartFloat 3s infinite ease-in-out;
        }
        @keyframes cartFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        #cart-link:hover {
            transform: scale(1.18) rotate(12deg) !important;
            box-shadow: 0 0 35px rgba(255, 107, 107, 0.8), 0 15px 40px rgba(192, 57, 43, 0.6);
        }

        .cart-badge {
            font-size: 0.75rem;
            font-weight: 900;
            min-width: 1.5em;
            height: 1.5em;
            background: #e74c3c;
            color: white;
            border: 2.5px solid #0a0a15;
            box-shadow: 0 3px 10px rgba(0,0,0,0.6);
            animation: badgePop 0.4s ease;
        }
        @keyframes badgePop {
            0% { transform: scale(0); }
            80% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            background: linear-gradient(135deg, #7c3aed, #5f27cd);
            color: white;
            border-radius: 50px;
            padding: 0.6rem 1.2rem;
            font-weight: 700;
            box-shadow: var(--glow);
        }

        /* Offcanvas */
        .offcanvas {
            background: linear-gradient(145deg, #151525, #1e1e30);
            border-left: none;
            border-radius: 1.5rem 0 0 1.5rem;
            box-shadow: -10px 0 40px rgba(0,0,0,0.4);
        }
        .offcanvas-header {
            background: linear-gradient(135deg, #7c3aed, #5f27cd);
            color: white;
            border-radius: 1.5rem 0 0 0;
        }

        /* ==================== CATEGORIES BAR (UNCHANGED STRUCTURE) ==================== */
        .categories-bar {
            background: #0f0f1f;
            padding: 0.9rem 0;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .categories-bar .dropdown-toggle {
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background: rgba(124, 58, 237, 0.15);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.3s ease;
        }
        .categories-bar .dropdown-toggle:hover {
            background: rgba(124, 58, 237, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }
        .categories-bar .dropdown-menu {
            background: #1e1e30;
            border: 1px solid #333;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            margin-top: 0.5rem;
            padding: 0.5rem;
        }
        .categories-bar .dropdown-item {
            color: #ddd;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            font-weight: 500;
            margin: 0.2rem 0;
        }
        .categories-bar .dropdown-item:hover {
            background: linear-gradient(135deg, #7c3aed, #5f27cd);
            color: white;
            transform: translateX(4px);
        }
        .categories-bar .dropdown:hover .dropdown-menu { display: block; }

        /* Gradient for SVG */
        <defs>
            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#ff6b6b"/>
                <stop offset="20%" stop-color="#feca57"/>
                <stop offset="40%" stop-color="#48dbfb"/>
                <stop offset="60%" stop-color="#10ac84"/>
                <stop offset="80%" stop-color="#5f27cd"/>
                <stop offset="100%" stop-color="#ff9ff3"/>
            </linearGradient>
        </defs>

        /* Responsive */
        @media (max-width: 1200px) {
            .search-box { max-width: 220px; }
            .action-btn { font-size: 0.8rem; padding: 0.5rem 0.9rem; }
        }
        @media (max-width: 992px) {
            .desktop-actions { display: none !important; }
            .mobile-menu-btn { display: flex !important; }
        }
    </style>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ session('error') }}',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            @endif
        });
    </script>

<!-- SVG Gradient Definition -->
<svg width="0" height="0">
    <defs>
        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#ff6b6b"/>
            <stop offset="20%" stop-color="#feca57"/>
            <stop offset="40%" stop-color="#48dbfb"/>
            <stop offset="60%" stop-color="#10ac84"/>
            <stop offset="80%" stop-color="#5f27cd"/>
            <stop offset="100%" stop-color="#ff9ff3"/>
        </linearGradient>
    </defs>
</svg>

<!-- ==================== SINGLE ROW NAVBAR ==================== -->
<nav class="main-navbar">
    <div class="container d-flex align-items-center flex-wrap gap-3">

        <!-- Brand -->
        <a href="{{ url('/') }}" class="brand">
            <svg viewBox="0 0 24 24" width="32" height="32">
                <path d="M20 4H4v2h16V4zm1 10v-2l-1-5H4l-1 5v2h1v6h10v-6h4v6h2v-6h1zm-9 3H6v-4h6v4z"/>
            </svg>
            <span class="d-none d-md-inline">VENDOMART</span>
            <span class="d-md-none">VM</span>
        </a>

        <!-- Search -->
        <form class="search-box d-flex" role="search">
            <input type="search" class="form-control me-2" placeholder="Search products..." aria-label="Search">
            <button class="btn d-flex align-items-center gap-1" type="submit">
                Search
            </button>
        </form>

        <!-- Desktop Actions -->
<div class="desktop-actions d-none d-lg-flex align-items-center gap-3 ms-auto">

  @if(Auth::guard('vendor')->check())
      <!-- Vendor is logged in -->
      <form method="POST" action="{{ route('vendor.logout') }}" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-danger">Logout</button>
      </form>
      <div class="ms-3">
          <a href="{{ url('/vendor') }}" class="btn btn-primary">Go to Dashboard</a>
      </div>
    @elseif(Auth::guard('admin')->check())
      <!-- Admin is logged in -->
      <a href="/logout" class="btn btn-danger">Logout</a>
      <div class="ms-3">
          <a href="{{ url('/admin') }}" class="btn btn-primary">Go to Dashboard</a>
      </div>
    @elseif(Auth::check())
      <!-- User is logged in (web guard) -->
      <a href="/logout" class="btn btn-danger">Logout</a>
      <div class="ms-3">
          <a href="{{ url('/user') }}" class="btn btn-primary">Go to Dashboard</a>
      </div>
    @else
      <!-- No one is logged in -->
      <a href="{{ url('select-role') }}" class="gradient-btn">
          <i class="bi bi-box-arrow-in-right me-2"></i> Login
      </a>
    @endif

  <a href="{{ url('cart-list/product') }}" id="cart-link" class="position-relative d-flex align-items-center justify-content-center">
      <i class="bi bi-cart3"></i>
      <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-badge">
          0
      </span>
  </a>
</div>

        <!-- Mobile Menu -->
        <button class="btn mobile-menu-btn d-lg-none ms-auto" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            Menu
        </button>
    </div>
</nav>

<!-- ==================== CATEGORIES BAR (UNCHANGED) ==================== -->
<div class="categories-bar">
    <div class="container d-flex justify-content-start align-items-center gap-3 flex-wrap">
        @foreach($category as $cat)
            <div class="dropdown">
                <a href="{{ route('category.sub_category', ['category' => $cat->c_name, 'sub_category' => 'all']) }}"
                   class="dropdown-toggle text-decoration-none" data-bs-toggle="dropdown">
                    {{ $cat->c_name }}
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('category.sub_category', ['category' => $cat->c_name, 'sub_category' => 'all']) }}">ALL</a></li>
                    @foreach($cat->subCategory as $subcat)
                        <li><a class="dropdown-item" href="{{ route('category.sub_category', ['category' => $cat->c_name, 'sub_category' => $subcat->c_name]) }}">
                            {{ $subcat->c_name }}
                        </a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>

<!-- ==================== MOBILE OFFCANVAS ==================== -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @if(Auth::guard('vendor')->check())
                <!-- Vendor is logged in -->
                <form method="POST" action="{{ route('vendor.logout') }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn w-100 btn-danger">Logout</button>
                </form>
                <a href="{{ url('/vendor') }}" class="btn w-100 mb-3 btn-primary">Go to Dashboard</a>
            @elseif(Auth::guard('admin')->check())
                <!-- Admin is logged in -->
                <form method="POST" action="{{ route('logout') }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn w-100 btn-danger">Logout</button>
                </form>
                <a href="{{ url('/admin') }}" class="btn w-100 mb-3 btn-primary">Go to Dashboard</a>
            @elseif(Auth::check())
                <!-- User is logged in (web guard) -->
                <form method="POST" action="{{ route('logout') }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn w-100 btn-danger">Logout</button>
                </form>
                <a href="{{ url('/user') }}" class="btn w-100 mb-3 btn-primary">Go to Dashboard</a>
            @else
                <!-- No one is logged in -->
                <a href="{{ url('vendor/login') }}" class="btn w-100 mb-3 action-btn">Become a Seller</a>
                <a href="{{ url('select-role') }}" class="btn w-100 gradient-btn">Login</a>
            @endif
        
        <a href="{{ url('cart-list/product') }}" class="btn w-100 mb-3 position-relative d-flex align-items-center justify-content-center" style="background:#c0392b;color:white;height:50px;">
            Cart
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-white text-danger cart-badge">
                {{ $cartCount }}
            </span>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.dropdown-toggle').forEach(el => new bootstrap.Dropdown(el));
    updateCartBadge();
});

function updateCartBadge() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let count = cart.reduce((s, i) => s + (i.quantity || 0), 0);
    let badge = document.getElementById('cart-badge');
    if (badge) {
        badge.textContent = count;
        badge.style.display = 'flex';
        if (count === 0) {
            badge.style.opacity = '0.7';
            badge.style.transform = 'scale(0.9)';
        } else {
            badge.style.opacity = '1';
            badge.style.transform = 'scale(1)';
            badge.animate([
                { transform: 'scale(1)' },
                { transform: 'scale(1.4)' },
                { transform: 'scale(1)' }
            ], { duration: 300, easing: 'ease-out' });
        }
    }
}

window.addEventListener('cartUpdated', updateCartBadge);

const originalSetItem = localStorage.setItem;
localStorage.setItem = function(key, value) {
    originalSetItem.call(this, key, value);
    if (key === 'cart') window.dispatchEvent(new Event('cartUpdated'));
};
</script>

</body>
</html>