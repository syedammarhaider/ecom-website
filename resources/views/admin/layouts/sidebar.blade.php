<style>
    /* ===== USER SIDEBAR - SAME PROFESSIONAL STYLE AS ADMIN ===== */
#layoutSidenav_nav {
    background: linear-gradient(135deg, rgba(20, 20, 40, 0.98), rgba(10, 10, 25, 0.98));
    min-height: 100vh;
    width: 250px;
    position: fixed;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 8px 0 40px rgba(0, 0, 0, 0.6);
    font-family: 'Segoe UI', system-ui, sans-serif;
    backdrop-filter: blur(16px);
    border-right: 1px solid rgba(100, 100, 180, 0.15);
    overflow: hidden;
}

/* ===== Nav Links ===== */
.sb-sidenav .nav-link {
    color: #d0d0ff;
    padding: 16px 22px;
    font-size: 15.5px;
    font-weight: 500;
    display: flex;
    align-items: center;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    border-radius: 14px;
    margin: 8px 14px;
    position: relative;
    overflow: hidden;
}

.sb-sidenav .nav-link::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(105, 95, 255, 0.25), rgba(80, 120, 255, 0.15));
    opacity: 0;
    transition: opacity 0.4s ease;
    border-radius: 14px;
}

.sb-sidenav .nav-link:hover::before {
    opacity: 1;
}

.sb-sidenav .nav-link:hover {
    background: linear-gradient(90deg, rgba(105, 95, 255, 0.3), rgba(80, 120, 255, 0.2));
    color: #ffffff;
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 12px 28px rgba(105, 95, 255, 0.35);
    border: 1px solid rgba(105, 95, 255, 0.4);
}

/* Icon Glow & Scale */
.sb-sidenav .nav-link .sb-nav-link-icon {
    min-width: 28px;
    text-align: center;
    font-size: 19px;
    color: #b0b0ff;
    transition: all 0.4s ease;
}

.sb-sidenav .nav-link:hover .sb-nav-link-icon {
    color: #fff;
    transform: scale(1.25) rotate(5deg);
}

/* Active */
.sb-sidenav .nav-link.active {
    background: linear-gradient(90deg, #6960ff, #5b8cff);
    color: #fff;
    font-weight: 600;
    transform: scale(1.03);
    box-shadow: 0 12px 35px rgba(105, 95, 255, 0.5);
    border: 1px solid rgba(105, 95, 255, 0.6);
}

/* Dropdown Submenu */
.sb-sidenav .collapse .nav-link {
    font-size: 14.5px;
    padding: 12px 20px 12px 52px;
    color: #c0c0ff;
    border-radius: 10px;
    margin: 5px 12px;
    border-left: 3px solid transparent;
    transition: all 0.35s ease;
}

.sb-sidenav .collapse .nav-link:hover {
    border-left-color: #6960ff;
    background: rgba(105, 95, 255, 0.2);
    color: #fff;
    transform: translateX(8px);
    box-shadow: 0 6px 15px rgba(105, 95, 255, 0.25);
}

/* Arrow */
.sb-sidenav .sb-sidenav-collapse-arrow i {
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.nav-link[aria-expanded="true"] .sb-sidenav-collapse-arrow i {
    transform: rotate(180deg);
}

/* Scrollbar */
.sb-sidenav-menu {
    overflow-y: auto;
    height: calc(100vh - 100px);
    padding-bottom: 30px;
}

.sb-sidenav-menu::-webkit-scrollbar { width: 6px; }
.sb-sidenav-menu::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #7c6fff, #5b8cff);
    border-radius: 10px;
}

/* Footer */
.sb-sidenav-footer {
    position: absolute;
    bottom: 0;
    width: 100%;
    padding: 22px 18px;
    background: rgba(15, 15, 35, 0.95);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(120, 120, 200, 0.2);
    text-align: center;
    color: #b0b0ff;
}

.sb-sidenav-footer p {
    color: #e0e0ff;
    font-weight: 600;
    font-size: 15.5px;
}

</style>

<div id="layoutSidenav">

    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <a class="nav-link" href="{{url('admin') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <!-- Dropdown (Product) -->
                    <!-- CHANGED: data-bs-target and aria-controls updated to use #collapseCategory -->
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCategory"
                        aria-expanded="false" aria-controls="collapseCategory">
                        <div class="sb-nav-link-icon"><i class="bi bi-shop"></i></div>
                        Manage Categories
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>

                    <div class="collapse" id="collapseCategory" data-bs-parent="#sidenavAccordion">
                        <!-- CHANGED -->
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{url('admin/add-category') }}">Add</a>
                            <a class="nav-link" href="{{url('admin/view-category') }}">View</a>
                        </nav>
                    </div>

                    <a class="nav-link" href="{{url('admin/users') }}">

                        <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>

                        Manage Users
                    </a>
                    <a class="nav-link" href="{{url('admin/vendors') }}">

                        <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                        Manage Vendors
                    </a>

                    <a class="nav-link" href="{{url('admin/orders') }}">

                        <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                        Manage Orders
                    </a>
                    <hr>



                    <a class="nav-link" href="{{url('/')}}" target="_blank">
                        <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                        Website Settings
                    </a>

                    <!-- CHANGED: data-bs-target and aria-controls updated to use #collapseBanner -->
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseBanner"
                        aria-expanded="false" aria-controls="collapseBanner">
                        <div class="sb-nav-link-icon"><i class="bi bi-image"></i></div>
                        Banner Settings
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>


                    <div class="collapse" id="collapseBanner" data-bs-parent="#sidenavAccordion">
                        <!-- CHANGED -->
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{url('admin/add-banner')}}">Add</a>
                            <a class="nav-link" href="{{url('admin/view-banner')}}">View</a>
                        </nav>
                    </div>
                    <hr>
                    <a class="nav-link" href="/">
                        <div class="sb-nav-link-icon"><i class="fas fa-globe"></i></div>
                        Go To Website
                    </a>

                    <a class="nav-link" href="/logout">
                        <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                        Logout
                    </a>

                    <hr class="dropdown-divider">

                    

                    <br><br><br><br><br>




                </div>

            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as:</div><br>
                <p>Admin</p>

            </div>
        </nav>
    </div>