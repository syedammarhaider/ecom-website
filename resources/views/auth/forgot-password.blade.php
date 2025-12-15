<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot Password • {{ ucfirst(request()->route('role') ?? 'User') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --accent: #00f2fe;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glow: 0 0 30px rgba(0, 242, 254, 0.4);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f23;
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animated Orbs */
        .bg-orb {
            position: fixed;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #667eea44, transparent 70%);
            filter: blur(80px);
            animation: floatOrb 25s infinite ease-in-out;
            z-index: 1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .bg-orb:nth-child(2) {
            width: 800px; height: 800px;
            background: radial-gradient(circle at 70% 80%, #764ba244, transparent 70%);
            animation-delay: -10s;
        }
        @keyframes floatOrb { 
            0%,100%{transform:translate(-50%,-50%) rotate(0deg)} 
            50%{transform:translate(-40%,-60%) rotate(180deg)} 
        }

        /* Floating Particles */
        .particles { 
            position: fixed; 
            top: 0; left: 0; 
            width: 100%; height: 100%; 
            z-index: 2; 
            pointer-events: none;
        }
        .particle {
            position: absolute;
            background: rgba(0, 242, 254, 0.15);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }
        @keyframes float { 
            0%{transform:translateY(100vh); opacity:0} 
            10%{opacity:1} 
            90%{opacity:1} 
            100%{transform:translateY(-100px); opacity:0} 
        }

        /* Perfect Centering Container */
        .container {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            z-index: 10;
        }

        .glass-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
            animation: cardRise 1.2s ease-out forwards;
            opacity: 0;
            transform: translateY(60px);
        }
        @keyframes cardRise { to { opacity: 1; transform: translateY(0); } }

        .card-header {
            background: var(--gradient);
            padding: 3rem 2rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card-header::before {
            content: ''; 
            position: absolute; 
            top: -50%; left: -50%; 
            width: 200%; height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate { to { transform: rotate(360deg); } }

        .icon-circle {
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .icon-circle i { font-size: 3rem; color: white; }

        .title { font-size: 2.5rem; font-weight: 900; color: white; margin-bottom: 0.5rem; letter-spacing: -1px; }
        .subtitle { color: rgba(255,255,255,0.9); font-weight: 500; max-width: 400px; margin: 0 auto; line-height: 1.6; }

        .card-body { padding: 2.5rem; background: rgba(255,255,255,0.08); }

        .input-group {
            position: relative;
            margin-bottom: 1.8rem;
        }
        .input-field {
            width: 100%;
            padding: 1.1rem 1rem 1.1rem 3.5rem;
            background: rgba(255,255,255,0.1);
            border: 2px solid transparent;
            border-radius: 16px;
            color: white;
            font-size: 1rem;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
        }
        .input-field:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255,255,255,0.15);
            box-shadow: var(--glow);
            transform: scale(1.02);
        }
        .input-field::placeholder { color: rgba(255,255,255,0.6); }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            font-size: 1.3rem;
            transition: all 0.4s ease;
            filter: drop-shadow(0 0 8px rgba(0,242,254,0.6));
        }
        .input-field:focus + .input-icon {
            transform: translateY(-50%) scale(1.3);
            color: white;
        }

        .reset-btn {
            width: 100%;
            padding: 1.1rem;
            background: var(--gradient);
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
        }
        .reset-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(102,126,234,0.6);
        }
        .reset-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.7s;
        }
        .reset-btn:hover::before { left: 100%; }

        .back-link {
            text-align: center;
            margin-top: 2rem;
            color: rgba(255,255,255,0.8);
        }
        .back-link a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
            position: relative;
        }
        .back-link a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.4s ease;
        }
        .back-link a:hover::after { width: 100%; }

        .status-message {
            background: rgba(0, 242, 254, 0.15);
            color: #00f2fe;
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(0, 242, 254, 0.3);
        }

        /* Enhanced Responsiveness */
        @media (max-width: 640px) {
            .container { padding: 1rem; }
            .card-header { padding: 2.5rem 1.5rem 2rem; }
            .title { font-size: 2.2rem; }
            .icon-circle { width: 85px; height: 85px; }
            .icon-circle i { font-size: 2.6rem; }
            .card-body { padding: 2rem 1.5rem; }
        }

        @media (max-width: 480px) {
            .title { font-size: 2rem; }
            .subtitle { font-size: 0.95rem; }
            .icon-circle { width: 80px; height: 80px; }
            .icon-circle i { font-size: 2.4rem; }
        }

        @media (min-height: 900px) {
            .container { padding-top: 2rem; padding-bottom: 2rem; }
        }
    </style>
</head>
<body>

    <div class="bg-orb"></div>
    <div class="bg-orb"></div>
    <div class="particles" id="particles"></div>

    <div class="container">
        <div class="glass-card">
            <div class="card-header">
                <div class="icon-circle">
                    <i class="fas fa-key"></i>
                </div>
                <h1 class="title">Forgot Password?</h1>
                <p class="subtitle">
                    No problem. Just enter your email and we’ll send you a password reset link.
                </p>
            </div>

            <div class="card-body">

                <!-- Success Message -->
                <x-auth-session-status class="status-message" :status="session('status')" />
                
                
                <form method="POST" action="{{ route('password.email', ['role' => request()->route('role')]) }}">
                    @csrf

                    <!-- Email -->
                    <div class="input-group">
                        <input 
                            type="email" 
                            name="email" 
                            id="email"
                            class="input-field" 
                            placeholder="Enter your email address" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus 
                            autocomplete="username"
                        />
                        <i class="fas fa-envelope input-icon"></i>
                        <x-input-error :messages="$errors->get('email')" class="text-red-400 text-sm mt-2" />
                    </div>

                    <button type="submit" class="reset-btn">
                        <span>Email Reset Link</span>
                        <i class="fas fa-paper-plane ml-3"></i>
                    </button>

                    <div class="back-link">
                        <a href="{{ route('login', ['role' => request()->route('role')]) }}">
                            Back to Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Particles Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const particles = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const p = document.createElement('div');
                p.classList.add('particle');
                p.style.width = p.style.height = Math.random() * 6 + 3 + 'px';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDelay = Math.random() * 15 + 's';
                p.style.animationDuration = Math.random() * 10 + 10 + 's';
                particles.appendChild(p);
            }
        });
    </script>
</body>
</html>