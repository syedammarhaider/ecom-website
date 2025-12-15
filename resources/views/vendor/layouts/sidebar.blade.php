<style>
/* ===== FINAL PERFECT ALIGNMENT – ICON + TEXT LEFT SIDE ===== */
#layoutSidenav_nav {
    background: linear-gradient(135deg, rgba(20, 20, 40, 0.98), rgba(10, 10, 25, 0.98));
    min-height: 100vh;
    width: 250px;
    position: fixed;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 8px 0 40px rgba(0, 0, 0, 0.6);
    font-family: 'Inter', 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-right: 1px solid rgba(100, 100, 180, 0.15);
    overflow: hidden;
    z-index: 1000;
}

/* Main Nav Links – Perfect Left Alignment */
.sb-sidenav .nav-link {
    color: #e0e0ff;
    padding: 17px 20px;                    /* Balanced padding */
    font-size: 15px;
    font-weight: 550;
    display: flex;
    align-items: center;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    border-radius: 14px;
    margin: 8px 14px;
    position: relative;
    overflow: hidden;
    letter-spacing: -0.02em;
}

/* Icon aur Text ke beech perfect gap */
.sb-nav-link-icon {
    width: 36px;              /* Fixed width for perfect alignment */
    min-width: 36px;
    text-align: center;
    font-size: 18px;
    color: #c0c0ff;
    transition: all 0.4s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Text ko icon ke exactly right mein rakho */
.sb-sidenav .nav-link > *:not(.sb-nav-link-icon):not(.sb-sidenav-collapse-arrow) {
    margin-left: 0;
    flex: 1;
}

/* Dropdown wale link ke liye arrow right mein */
.sb-sidenav-collapse-arrow {
    margin-left: auto;
    padding-left: 10px;
    display: flex;
    align-items: center;
}

/* Hover Effects */
.sb-sidenav .nav-link::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(105, 95, 255, 0.28), rgba(80, 120, 255, 0.18));
    opacity: 0;
    transition: opacity 0.4s ease;
    border-radius: 14px;
}
.sb-sidenav .nav-link:hover::before { opacity: 1; }
.sb-sidenav .nav-link:hover {
    color: #fff;
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 12px 28px rgba(105, 95, 255, 0.35);
    border: 1px solid rgba(105, 95, 255, 0.4);
}
.sb-sidenav .nav-link:hover .sb-nav-link-icon {
    color: #fff;
    transform: scale(1.3) rotate(8deg);
}

/* Active */
.sb-sidenav .nav-link.active {
    background: linear-gradient(90deg, #6960ff, #5b8cff);
    color: #fff;
    font-weight: 600;
    box-shadow: 0 12px 35px rgba(105, 95, 255, 0.5);
    border: 1px solid rgba(105, 95, 255, 0.6);
}

/* Dropdown Arrow */
.sb-sidenav-collapse-arrow i {
    transition: transform 0.4s ease;
    font-size: 13px;
    color: #c0c0ff;
}
.nav-link[aria-expanded="true"] .sb-sidenav-collapse-arrow i {
    transform: rotate(180deg);
    color: #fff;
}

/* Submenu */
.sb-sidenav .collapse .nav-link {
    padding: 11px 20px 11px 62px !important;  /* Perfect indent */
    font-size: 14.2px;
    font-weight: 540;
    color: #d0d0ff;
}

/* Footer & Scrollbar */
.sb-sidenav-footer {
    position: absolute;
    bottom: 0; width: 100%;
    padding: 24px 20px;
    background: rgba(15, 15, 35, 0.95);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(120, 120, 200, 0.2);
    text-align: center;
}
.sb-sidenav-footer p {
    color: #ffffff;
    font-weight: 600;
    font-size: 15.8px;
    margin-top: 5px;
}

.sb-sidenav-menu::-webkit-scrollbar { width: 5px; }
.sb-sidenav-menu::-webkit-scrollbar-thumb {
    background: linear-gradient(#8b7eff, #5b8cff);
    border-radius: 10px;
}
</style>

<div id="layoutSidenav">


    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <a class="nav-link" href="{{url('vendor') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <!-- Dropdown (Product) -->
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProduct"
                        aria-expanded="false" aria-controls="collapseProduct">
                        <div class="sb-nav-link-icon"><i class="bi bi-shop"></i></div>
                        Product
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseProduct" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{url('vendor/add-product') }}">Add</a>
                            <a class="nav-link" href="{{url('vendor/view-product') }}">View</a>
                        </nav>
                    </div>

                    <a class="nav-link" href="{{url('vendor/orders') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-clock-rotate-left"></i></div>
                        Order
                    </a>
                   
                    <a class="nav-link" href="{{url('vendor/profile') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-address-card"></i></div>
                        Profile
                    </a>
                    <hr>

                    <a class="nav-link" href="{{ url('/') }}">
    <div class="sb-nav-link-icon"><i class="fas fa-globe"></i></div>
    Go To Website
</a>

<form method="POST" action="{{ route('vendor.logout') }}">
    @csrf
    <button type="submit" class="nav-link btn btn-link p-0" style="color: inherit; text-align: left; width: 100%;">
        <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
        Logout
    </button>
</form>

                </div>


            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as:</div><br>
                <p>{{ session('vendorName')  }}</p>

            </div>
        </nav>
    </div>