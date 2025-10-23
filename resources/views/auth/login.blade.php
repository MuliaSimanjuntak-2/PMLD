<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - AutoPentest</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background: #0f172a;
            color: #ffffff;
            overflow-x: hidden;
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.6); }
        }

        @keyframes particle-float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }

        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-glow { animation: glow 3s ease-in-out infinite; }

        /* Glassmorphism */
        .glass {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        /* Text gradient */
        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 50%, #94a3b8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Particles */
        .particle {
            position: fixed;
            width: 4px;
            height: 4px;
            background: rgba(99, 102, 241, 0.6);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
            animation: particle-float 15s linear infinite;
        }

        .particle:nth-child(2n) {
            background: rgba(14, 165, 233, 0.5);
            animation-delay: -5s;
            animation-duration: 12s;
        }

        .particle:nth-child(3n) {
            background: rgba(168, 85, 247, 0.4);
            animation-delay: -10s;
            animation-duration: 18s;
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div style="position: fixed; inset: 0; background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); z-index: 0;"></div>
    <div style="position: fixed; inset: 0; background: radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 50%); z-index: 1;"></div>
    <div style="position: fixed; inset: 0; background: radial-gradient(circle at 80% 70%, rgba(14, 165, 233, 0.1) 0%, transparent 50%); z-index: 1;"></div>
    
    <!-- Floating particles -->
    <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
    <div class="particle" style="left: 20%; animation-delay: -2s;"></div>
    <div class="particle" style="left: 30%; animation-delay: -4s;"></div>
    <div class="particle" style="left: 50%; animation-delay: -6s;"></div>
    <div class="particle" style="left: 70%; animation-delay: -8s;"></div>
    <div class="particle" style="left: 80%; animation-delay: -10s;"></div>
    <div class="particle" style="left: 90%; animation-delay: -12s;"></div>

<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem; position: relative; z-index: 10;"
    <div style="max-width: 28rem; width: 100%; display: flex; flex-direction: column; gap: 2rem;">
        <div style="text-align: center;">
            <!-- Logo -->
            <div style="position: relative; display: inline-block;" class="animate-float">
                <div style="width: 5rem; height: 5rem; background: linear-gradient(135deg, #6366f1, #4338ca); border-radius: 1rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 30px 60px rgba(99, 102, 241, 0.4); margin: 0 auto;" class="animate-glow">
                    <svg style="width: 2.5rem; height: 2.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div style="position: absolute; top: -0.25rem; right: -0.25rem; width: 1.5rem; height: 1.5rem; background: #06b6d4; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(6, 182, 212, 0.6);">
                    <svg style="width: 0.75rem; height: 0.75rem; color: #0f172a;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
            
            <!-- Title -->
            <h2 class="text-gradient" style="margin-top: 2rem; font-size: 2.5rem; font-weight: 900; margin-bottom: 0.75rem; line-height: 1.1;">
                Welcome Back
            </h2>
            <p style="font-size: 1.125rem; color: #9ca3af; margin-bottom: 0.5rem;">
                Sign in to your AutoPentest account
            </p>
            <p style="font-size: 0.875rem; color: #6b7280;">
                Don't have an account?
                <a href="{{ route('register') }}" style="font-weight: 600; color: #818cf8; text-decoration: none; transition: color 0.3s ease;"
                   onmouseover="this.style.color='#a5b4fc';"
                   onmouseout="this.style.color='#818cf8';">
                    Create one here
                </a>
            </p>
        </div>

        <!-- Login Form -->
        <div class="glass" style="border-radius: 1.5rem; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            <form style="display: flex; flex-direction: column; gap: 1.5rem;" action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Error Messages -->
                @if ($errors->any())
                    <div style="border-radius: 0.75rem; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 1rem;">
                        <div style="display: flex;">
                            <div style="flex-shrink: 0;">
                                <svg style="height: 1.25rem; width: 1.25rem; color: #f87171;" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div style="margin-left: 0.75rem;">
                                <h3 style="font-size: 0.875rem; font-weight: 500; color: #fca5a5;">
                                    Authentication Failed
                                </h3>
                                <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #f87171;">
                                    <ul style="list-style: disc; padding-left: 1.25rem;">
                                        @foreach ($errors->all() as $error)
                                            <li style="margin-bottom: 0.25rem;">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Success Messages -->
                @if (session('success'))
                    <div style="border-radius: 0.75rem; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); padding: 1rem;">
                        <div style="display: flex;">
                            <div style="flex-shrink: 0;">
                                <svg style="height: 1.25rem; width: 1.25rem; color: #4ade80;" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div style="margin-left: 0.75rem;">
                                <p style="font-size: 0.875rem; font-weight: 500; color: #86efac;">
                                    {{ session('success') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Email Input -->
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="email" style="display: block; font-size: 0.875rem; font-weight: 500; color: #e2e8f0;">Email Address</label>
                    <div style="position: relative;">
                        <div style="position: absolute; inset-y: 0; left: 0; padding-left: 0.75rem; display: flex; align-items: center; pointer-events: none;">
                            <svg style="height: 1.25rem; width: 1.25rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            autocomplete="email" 
                            required 
                            value="{{ old('email') }}"
                            style="display: block; width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem;"
                            placeholder="Enter your email address"
                            onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                            onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                            onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                            onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                        >
                    </div>
                </div>

                <!-- Password Input -->
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="password" style="display: block; font-size: 0.875rem; font-weight: 500; color: #e2e8f0;">Password</label>
                    <div style="position: relative;">
                        <div style="position: absolute; inset-y: 0; left: 0; padding-left: 0.75rem; display: flex; align-items: center; pointer-events: none;">
                            <svg style="height: 1.25rem; width: 1.25rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            autocomplete="current-password" 
                            required 
                            style="display: block; width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem;"
                            placeholder="Enter your password"
                            onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                            onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                            onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                            onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                        >
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center;">
                        <input 
                            id="remember" 
                            name="remember" 
                            type="checkbox" 
                            style="height: 1rem; width: 1rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.25rem; accent-color: #6366f1;"
                        >
                        <label for="remember" style="margin-left: 0.5rem; display: block; font-size: 0.875rem; color: #e2e8f0;">
                            Remember me
                        </label>
                    </div>

                    <div style="font-size: 0.875rem;">
                        <a href="#" style="font-weight: 500; color: #818cf8; text-decoration: none; transition: color 0.3s ease;"
                           onmouseover="this.style.color='#a5b4fc';"
                           onmouseout="this.style.color='#818cf8';">
                            Forgot password?
                        </a>
                    </div>
                </div>

                <!-- Sign In Button -->
                <div>
                    <button 
                        type="submit" 
                        style="position: relative; width: 100%; display: flex; justify-content: center; align-items: center; padding: 0.875rem 1rem; border: none; font-size: 0.875rem; font-weight: 700; border-radius: 0.75rem; color: white; background: linear-gradient(135deg, #4f46e5, #7c3aed); transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3); cursor: pointer;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 20px 40px rgba(99, 102, 241, 0.4)'; this.style.background='linear-gradient(135deg, #6366f1, #8b5cf6)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(99, 102, 241, 0.3)'; this.style.background='linear-gradient(135deg, #4f46e5, #7c3aed)';"
                        onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5), 0 10px 30px rgba(99, 102, 241, 0.3)';"
                        onblur="this.style.boxShadow='0 10px 30px rgba(99, 102, 241, 0.3)';"
                    >
                        <svg style="width: 1.25rem; height: 1.25rem; color: #c4b5fd; margin-right: 0.5rem; transition: color 0.3s ease;" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                        Sign in to AutoPentest
                    </button>
                </div>
            </form>

            <!-- Demo Accounts -->
            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(75, 85, 99, 0.5);">
                <p style="text-align: center; font-size: 0.875rem; color: #9ca3af; margin-bottom: 1rem;">🚀 Demo Accounts Available:</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; font-size: 0.75rem;">
                    <div style="text-align: center; padding: 1rem; background: rgba(30, 41, 59, 0.3); border-radius: 0.75rem; border: 1px solid rgba(75, 85, 99, 0.5);">
                        <div style="font-weight: 700; color: #818cf8; margin-bottom: 0.5rem;">👑 Admin Account</div>
                        <div style="color: #e2e8f0; margin-bottom: 0.25rem;">admin@autopentest.com</div>
                        <div style="color: #9ca3af;">admin123</div>
                    </div>
                    <div style="text-align: center; padding: 1rem; background: rgba(30, 41, 59, 0.3); border-radius: 0.75rem; border: 1px solid rgba(75, 85, 99, 0.5);">
                        <div style="font-weight: 700; color: #06b6d4; margin-bottom: 0.5rem;">👤 User Account</div>
                        <div style="color: #e2e8f0; margin-bottom: 0.25rem;">user@autopentest.com</div>
                        <div style="color: #9ca3af;">user123</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Effects Script -->
    <script>
        // Enhanced particle system
        function createRandomParticle() {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDuration = (Math.random() * 10 + 8) + 's';
            particle.style.animationDelay = Math.random() * 5 + 's';
            
            // Random colors
            const colors = [
                'rgba(99, 102, 241, 0.6)',
                'rgba(14, 165, 233, 0.5)',
                'rgba(168, 85, 247, 0.4)',
                'rgba(16, 185, 129, 0.5)'
            ];
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            
            document.body.appendChild(particle);
            
            // Remove particle after animation
            setTimeout(() => {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 20000);
        }
        
        // Create particles periodically
        setInterval(createRandomParticle, 3000);
        
        // Smooth scroll for better UX
        document.documentElement.style.scrollBehavior = 'smooth';

        // Form validation enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            // Real-time validation feedback
            emailInput.addEventListener('input', function() {
                if (this.value && !this.validity.valid) {
                    this.style.borderColor = 'rgba(239, 68, 68, 0.5)';
                } else if (this.value && this.validity.valid) {
                    this.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                } else {
                    this.style.borderColor = 'rgba(75, 85, 99, 0.5)';
                }
            });
            
            passwordInput.addEventListener('input', function() {
                if (this.value.length >= 6) {
                    this.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                } else if (this.value.length > 0) {
                    this.style.borderColor = 'rgba(245, 158, 11, 0.5)';
                } else {
                    this.style.borderColor = 'rgba(75, 85, 99, 0.5)';
                }
            });
        });
    </script>
</body>
</html>