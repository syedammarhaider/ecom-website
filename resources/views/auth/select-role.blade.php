<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Select Role - Role-Based Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; min-height: 100vh; background: #f7fafc; overflow-x: hidden; }
        
        /* Background Effects */
        .bg-effects { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; }
        .animated-bg {
            background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c, #4facfe, #00f2fe, #43e97b, #38f9d7);
            background-size: 400% 400%; animation: gradientShift 30s ease infinite; filter: blur(5px);
            width: 100%; height: 100%;
        }
        .particles { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .particle {
            position: absolute; border-radius: 50%; background: rgba(102, 126, 234, 0.15);
            animation: float 20s infinite linear; opacity: 0.7;
        }
        
        /* Main Content */
        .overlay { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); min-height: 100vh; }
        .content-container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        
        /* Header */
        .page-header { text-align: center; margin-bottom: 4rem; }
        .page-title {
            font-size: 3.5rem; font-weight: 800; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 1rem;
            position: relative; display: inline-block;
        }
        .page-title::after {
            content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%);
            width: 100px; height: 4px; background: linear-gradient(90deg, #667eea, #764ba2); border-radius: 2px;
        }
        .page-subtitle { font-size: 1.25rem; color: #4a5568; max-width: 600px; margin: 0 auto; line-height: 1.6; }
        
        /* Cards Grid */
        .roles-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 3rem; }
        
        /* Role Cards */
        .role-card {
            background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease; cursor: pointer; display: flex; flex-direction: column; height: 100%;
        }
        .role-card:hover { transform: translateY(-15px) scale(1.03); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15); }
        .role-card:hover .role-icon { animation: bounce 0.5s ease; }
        
        .role-card-header {
            padding: 2.5rem 2rem; text-align: center; color: white; position: relative; overflow: hidden;
        }
        .role-card-header::after {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 100%);
        }
        .role-icon { font-size: 4rem; margin-bottom: 1.5rem; filter: drop-shadow(0 5px 10px rgba(0, 0, 0, 0.2)); }
        .role-title { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; text-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); }
        
        .role-card-body { padding: 2rem; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .role-features { list-style: none; margin-bottom: 1.5rem; }
        .role-feature { display: flex; align-items: center; margin-bottom: 0.75rem; font-size: 0.95rem; color: #718096; }
        .role-feature i { margin-right: 0.5rem; color: #667eea; }
        
        .role-action {
            display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 1.1rem;
            padding: 0.75rem 1.5rem; border-radius: 50px; transition: all 0.2s ease; margin-top: auto;
        }
        
        /* Card Specific Styles */
        .customer-card .role-card-header { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .customer-card .role-action { color: #4facfe; background: rgba(79, 172, 254, 0.1); }
        .customer-card:hover .role-action { background: rgba(79, 172, 254, 0.2); color: #3182ce; }
        
        .vendor-card .role-card-header { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .vendor-card .role-action { color: #43e97b; background: rgba(67, 233, 123, 0.1); }
        .vendor-card:hover .role-action { background: rgba(67, 233, 123, 0.2); color: #38a169; }
        
        .admin-card .role-card-header { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .admin-card .role-action { color: #fa709a; background: rgba(250, 112, 154, 0.1); }
        .admin-card:hover .role-action { background: rgba(250, 112, 154, 0.2); color: #d53f8c; }
        
        /* Footer */
        .page-footer { text-align: center; padding: 2rem 0; color: #4a5568; font-size: 1.1rem; position: relative; }
        .page-footer::before {
            content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%);
            width: 200px; height: 2px; background: linear-gradient(90deg, transparent, #667eea, transparent);
        }
        .highlight { color: #667eea; font-weight: 600; }
        
        /* Animations */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 0.7; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 0.9; }
            100% { transform: translateY(0) rotate(360deg); opacity: 0.7; }
        }
        @keyframes bounce {
            0%, 20%, 60%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            80% { transform: translateY(-5px); }
        }
        .fade-in { animation: fadeIn 1s ease forwards; }
        .slide-up { animation: slideUp 0.8s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Responsive */
        @media (max-width: 768px) {
            .content-container { padding: 1rem; }
            .page-title { font-size: 2.5rem; }
            .roles-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .role-card-header { padding: 2rem 1.5rem; }
            .role-icon { font-size: 3rem; }
            .role-title { font-size: 1.75rem; }
        }
        @media (max-width: 480px) {
            .page-title { font-size: 2rem; }
            .page-subtitle { font-size: 1rem; }
            .role-card-body { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <!-- Background Effects -->
    <div class="bg-effects">
        <div class="animated-bg"></div>
        <div class="particles" id="particles"></div>
    </div>

    <!-- Main Content -->
    <div class="overlay">
        <div class="content-container">
            <!-- Header -->
            <header class="page-header fade-in">
                <h1 class="page-title">Choose Your Role</h1>
                <p class="page-subtitle">Your journey starts with choosing a role.</p>
            </header>

            <!-- Role Cards -->
            <div class="roles-grid">
                <!-- Customer Card -->
                <a href="{{ url('/login/user') }}" class="role-card customer-card slide-up" style="animation-delay: 0.1s;">
                    <div class="role-card-header">
                        <i class="fas fa-user role-icon"></i>
                        <h2 class="role-title">User</h2>
                    </div>
                    <div class="role-card-body">
                        <ul class="role-features">
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Browse product catalog</li>
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Place and track orders</li>
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Manage personal profile</li>
                        </ul>
                        <div class="role-action">
                            Continue as user<i class="fas fa-arrow-right ml-2"></i>
                        </div>
                    </div>
                </a>

                <!-- Vendor Card -->
                <a href="{{ url('/login/vendor') }}" class="role-card vendor-card slide-up" style="animation-delay: 0.2s;">
                    <div class="role-card-header">
                        <i class="fas fa-store role-icon"></i>
                        <h2 class="role-title">Vendor</h2>
                    </div>
                    <div class="role-card-body">
                        <ul class="role-features">
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Manage product listings</li>
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Process customer orders</li>
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Manage inventory</li>
                        </ul>
                        <div class="role-action">
                            Continue as Vendor <i class="fas fa-arrow-right ml-2"></i>
                        </div>
                    </div>
                </a>

                <!-- Admin Card -->
                <a href="{{ url('/login/admin') }}" class="role-card admin-card slide-up" style="animation-delay: 0.3s;">
                    <div class="role-card-header">
                        <i class="fas fa-shield-alt role-icon"></i>
                        <h2 class="role-title">Administrator</h2>
                    </div>
                    <div class="role-card-body">
                        <ul class="role-features">
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Manage users and vendors</li>
                            <li class="role-feature"><i class="fas fa-check-circle"></i> Platform analytics</li>
                            <li class="role-feature"><i class="fas fa-check-circle"></i> System configuration</li>
                        </ul>
                        <div class="role-action">
                            Continue as Admin <i class="fas fa-arrow-right ml-2"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Footer -->
            <footer class="page-footer fade-in" style="animation-delay: 0.5s;">
                <p>After selecting your role, you can <span class="highlight">Login</span> or <span class="highlight">Register</span> for an account.</p>
            </footer>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Create particles
            const particles = document.getElementById('particles');
            for (let i = 0; i < 30; i++) {
                const p = document.createElement('div');
                p.classList.add('particle');
                p.style.width = p.style.height = Math.random() * 60 + 20 + 'px';
                p.style.left = Math.random() * 100 + '%';
                p.style.top = Math.random() * 100 + '%';
                p.style.animationDelay = Math.random() * 20 + 's';
                p.style.animationDuration = Math.random() * 10 + 20 + 's';
                particles.appendChild(p);
            }
            
            // Card hover effects
            document.querySelectorAll('.role-card').forEach(card => {
                card.addEventListener('mouseenter', () => card.classList.add('selected'));
                card.addEventListener('mouseleave', () => card.classList.remove('selected'));
            });
        });
    </script>
</body>
</html>