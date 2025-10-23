<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - AutoPentest</title>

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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div style="position: absolute; top: -0.25rem; right: -0.25rem; width: 1.5rem; height: 1.5rem; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(16, 185, 129, 0.6);">
                    <svg style="width: 0.75rem; height: 0.75rem; color: #0f172a;" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2L3 7v11a2 2 0 002 2h10a2 2 0 002-2V7l-7-5z"/>
                        <polyline points="8,11 10,13 16,7"/>
                    </svg>
                </div>
            </div>
            
            <!-- Title -->
            <h2 class="text-gradient" style="margin-top: 2rem; font-size: 2.5rem; font-weight: 900; margin-bottom: 0.75rem; line-height: 1.1;">
                Join AutoPentest
            </h2>
            <p style="font-size: 1.125rem; color: #9ca3af; margin-bottom: 0.5rem;">
                Create your security testing account
            </p>
            <p style="font-size: 0.875rem; color: #6b7280;">
                Already have an account?
                <a href="{{ route('login') }}" style="font-weight: 600; color: #818cf8; text-decoration: none; transition: color 0.3s ease;"
                   onmouseover="this.style.color='#a5b4fc';"
                   onmouseout="this.style.color='#818cf8';">
                    Sign in here
                </a>
            </p>
        </div>

        <!-- Register Form -->
        <div class="glass" style="border-radius: 1.5rem; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            <form style="display: flex; flex-direction: column; gap: 1.5rem;" action="{{ route('register.post') }}" method="POST">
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
                                    Registration Failed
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

                <!-- Form Fields Grid -->
                <div style="display: grid; gap: 1.25rem;">
                    <!-- Name Input -->
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="name" style="display: block; font-size: 0.875rem; font-weight: 500; color: #e2e8f0;">Full Name</label>
                        <div style="position: relative;">
                            <div style="position: absolute; inset-y: 0; left: 0; padding-left: 0.75rem; display: flex; align-items: center; pointer-events: none;">
                                <svg style="height: 1.25rem; width: 1.25rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input 
                                id="name" 
                                name="name" 
                                type="text" 
                                autocomplete="name" 
                                required 
                                value="{{ old('name') }}"
                                style="display: block; width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem;"
                                placeholder="Enter your full name"
                                onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                                onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                                onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                                onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                            >
                        </div>
                    </div>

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

                    <!-- Phone Input -->
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="phone" style="display: block; font-size: 0.875rem; font-weight: 500; color: #e2e8f0;">Phone Number <span style="color: #9ca3af;">(Optional)</span></label>
                        <div style="position: relative;">
                            <div style="position: absolute; inset-y: 0; left: 0; padding-left: 0.75rem; display: flex; align-items: center; pointer-events: none;">
                                <svg style="height: 1.25rem; width: 1.25rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <input 
                                id="phone" 
                                name="phone" 
                                type="tel" 
                                value="{{ old('phone') }}"
                                style="display: block; width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem;"
                                placeholder="Enter your phone number"
                                onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                                onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                                onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                                onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                            >
                        </div>
                    </div>

                    <!-- Bio Input -->
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="bio" style="display: block; font-size: 0.875rem; font-weight: 500; color: #e2e8f0;">Bio <span style="color: #9ca3af;">(Optional)</span></label>
                        <textarea 
                            id="bio" 
                            name="bio" 
                            rows="3"
                            style="display: block; width: 100%; padding: 0.75rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem; resize: vertical; min-height: 5rem;"
                            placeholder="Tell us about yourself..."
                            onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                            onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                            onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                            onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                        >{{ old('bio') }}</textarea>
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
                                autocomplete="new-password" 
                                required 
                                style="display: block; width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem;"
                                placeholder="Enter password (min. 6 characters)"
                                onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                                onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                                onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                                onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                            >
                        </div>
                    </div>

                    <!-- Confirm Password Input -->
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="password_confirmation" style="display: block; font-size: 0.875rem; font-weight: 500; color: #e2e8f0;">Confirm Password</label>
                        <div style="position: relative;">
                            <div style="position: absolute; inset-y: 0; left: 0; padding-left: 0.75rem; display: flex; align-items: center; pointer-events: none;">
                                <svg style="height: 1.25rem; width: 1.25rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                type="password" 
                                autocomplete="new-password" 
                                required 
                                style="display: block; width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.75rem; color: white; transition: all 0.3s ease; font-size: 0.875rem;"
                                placeholder="Confirm your password"
                                onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(99, 102, 241, 0.5)'; this.style.borderColor='rgba(99, 102, 241, 0.5)';"
                                onblur="this.style.boxShadow='none'; this.style.borderColor='rgba(75, 85, 99, 0.5)';"
                                onmouseover="this.style.background='rgba(30, 41, 59, 0.7)';"
                                onmouseout="this.style.background='rgba(30, 41, 59, 0.5)';"
                            >
                        </div>
                    </div>
                </div>

                <!-- Terms Checkbox -->
                <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                    <input 
                        id="terms" 
                        name="terms" 
                        type="checkbox" 
                        required
                        style="height: 1rem; width: 1rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(75, 85, 99, 0.5); border-radius: 0.25rem; accent-color: #6366f1; margin-top: 0.125rem;"
                    >
                    <label for="terms" style="display: block; font-size: 0.875rem; color: #e2e8f0; line-height: 1.4;">
                        I agree to the 
                        <a href="#" style="color: #818cf8; text-decoration: none; transition: color 0.3s ease;"
                           onmouseover="this.style.color='#a5b4fc';"
                           onmouseout="this.style.color='#818cf8';">Terms of Service</a> 
                        and 
                        <a href="#" style="color: #818cf8; text-decoration: none; transition: color 0.3s ease;"
                           onmouseover="this.style.color='#a5b4fc';"
                           onmouseout="this.style.color='#818cf8';">Privacy Policy</a>
                    </label>
                </div>

                <!-- Create Account Button -->
                <div>
                    <button 
                        type="submit" 
                        style="position: relative; width: 100%; display: flex; justify-content: center; align-items: center; padding: 0.875rem 1rem; border: none; font-size: 0.875rem; font-weight: 700; border-radius: 0.75rem; color: white; background: linear-gradient(135deg, #10b981, #059669); transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3); cursor: pointer;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 20px 40px rgba(16, 185, 129, 0.4)'; this.style.background='linear-gradient(135deg, #16a34a, #15803d)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(16, 185, 129, 0.3)'; this.style.background='linear-gradient(135deg, #10b981, #059669)';"
                        onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 2px rgba(16, 185, 129, 0.5), 0 10px 30px rgba(16, 185, 129, 0.3)';"
                        onblur="this.style.boxShadow='0 10px 30px rgba(16, 185, 129, 0.3)';"
                    >
                        <svg style="width: 1.25rem; height: 1.25rem; color: #d1fae5; margin-right: 0.5rem;" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
                        </svg>
                        Create Account
                    </button>
                </div>

                <!-- Info Box -->
                <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 0.75rem;">
                    <div style="display: flex;">
                        <div style="flex-shrink: 0;">
                            <svg style="height: 1.25rem; width: 1.25rem; color: #60a5fa;" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div style="margin-left: 0.75rem;">
                            <p style="font-size: 0.875rem; color: #93c5fd;">
                                <strong style="color: #dbeafe;">New users register as "User" role.</strong> Users can create and manage their own pentest requests. Contact admin for role changes.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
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
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            
            // Real-time validation feedback
            nameInput.addEventListener('input', function() {
                if (this.value.length >= 2) {
                    this.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                } else if (this.value.length > 0) {
                    this.style.borderColor = 'rgba(245, 158, 11, 0.5)';
                } else {
                    this.style.borderColor = 'rgba(75, 85, 99, 0.5)';
                }
            });
            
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
                const strength = getPasswordStrength(this.value);
                if (strength >= 3) {
                    this.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                } else if (strength >= 2) {
                    this.style.borderColor = 'rgba(245, 158, 11, 0.5)';
                } else if (this.value.length > 0) {
                    this.style.borderColor = 'rgba(239, 68, 68, 0.5)';
                } else {
                    this.style.borderColor = 'rgba(75, 85, 99, 0.5)';
                }
                
                // Check confirm password match
                if (confirmPasswordInput.value) {
                    checkPasswordMatch();
                }
            });
            
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
            
            function checkPasswordMatch() {
                if (confirmPasswordInput.value === passwordInput.value && confirmPasswordInput.value.length > 0) {
                    confirmPasswordInput.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                } else if (confirmPasswordInput.value.length > 0) {
                    confirmPasswordInput.style.borderColor = 'rgba(239, 68, 68, 0.5)';
                } else {
                    confirmPasswordInput.style.borderColor = 'rgba(75, 85, 99, 0.5)';
                }
            }
            
            function getPasswordStrength(password) {
                let strength = 0;
                if (password.length >= 6) strength++;
                if (password.match(/[a-z]/)) strength++;
                if (password.match(/[A-Z]/)) strength++;
                if (password.match(/[0-9]/)) strength++;
                if (password.match(/[^a-zA-Z0-9]/)) strength++;
                return strength;
            }
        });
    </script>
</body>
</html>