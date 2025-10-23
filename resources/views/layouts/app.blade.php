<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="pentest-api-base" content="{{ env('MIX_PENTEST_API_BASE', '/api') }}">

    <title>@yield('title', 'Auto Pentest - Security Testing Platform')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    <link rel="stylesheet" href="{{ asset('build/assets/app-12345678.css') }}">
    <script src="{{ asset('build/assets/app-12345678.js') }}"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-dark-grid { background-image: linear-gradient(rgba(59, 130, 246, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(59, 130, 246, 0.1) 1px, transparent 1px); background-size: 20px 20px; }
    </style>
</head>
<body class="bg-dark-900 text-gray-100 font-sans antialiased min-h-screen" x-data="{ mobileMenuOpen: false }">
    <!-- Background Pattern -->
    <div class="fixed inset-0 bg-dark-grid opacity-20 pointer-events-none"></div>
    
    <!-- Mobile menu button -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button 
            @click="mobileMenuOpen = !mobileMenuOpen"
            type="button" 
            class="bg-dark-800/80 backdrop-blur-sm p-2 rounded-lg text-gray-300 hover:text-white hover:bg-dark-700/80 focus:outline-none focus:ring-2 focus:ring-royal-500 border border-dark-700 shadow-lg"
            aria-expanded="false"
            aria-label="Open main menu"
        >
            <svg class="h-6 w-6" x-show="!mobileMenuOpen" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <svg class="h-6 w-6" x-show="mobileMenuOpen" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="bg-dark-800/95 backdrop-blur-sm shadow-2xl border-b border-dark-700 relative z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center group">
                            <div class="relative">
                                <svg class="h-8 w-8 text-royal-500 group-hover:text-royal-400 transition-colors duration-200" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                </svg>
                                <div class="absolute inset-0 bg-royal-500 opacity-20 blur-lg group-hover:opacity-30 transition-opacity duration-200"></div>
                            </div>
                            <span class="ml-3 text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent group-hover:from-royal-400 group-hover:to-cyan-400 transition-all duration-300">
                                AutoPentest
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex lg:items-center lg:space-x-6">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" 
                               class="text-gray-300 hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-dark-700/50 {{ request()->routeIs('admin.*') ? 'text-royal-400 bg-royal-500/10 border border-royal-500/30' : '' }}">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    Admin Dashboard
                                </span>
                            </a>
                        @endif
                        
                        @if(auth()->user()->isUser())
                            <a href="{{ route('pentest.index') }}" 
                               class="text-gray-300 hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-dark-700/50 {{ request()->routeIs('pentest.index') ? 'text-royal-400 bg-royal-500/10 border border-royal-500/30' : '' }}">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    My Requests
                                </span>
                            </a>
                            <a href="{{ route('pentest.history') }}" 
                               class="text-gray-300 hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-dark-700/50 {{ request()->routeIs('pentest.history') ? 'text-royal-400 bg-royal-500/10 border border-royal-500/30' : '' }}">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    History
                                </span>
                            </a>
                            <a href="{{ route('pentest.create') }}" 
                               class="group relative bg-gradient-to-r from-royal-600 to-royal-700 text-white hover:from-royal-500 hover:to-royal-600 px-6 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:ring-offset-2 focus:ring-offset-dark-800 shadow-lg hover:shadow-royal-500/25">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    New Request
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-royal-400 to-cyan-400 opacity-0 group-hover:opacity-20 transition-opacity duration-200 rounded-lg"></div>
                            </a>
                        @endif
                        
                        <!-- User Menu -->
                        <div class="relative" x-data="{ userMenuOpen: false }">
                            <button 
                                @click="userMenuOpen = !userMenuOpen"
                                @click.away="userMenuOpen = false"
                                type="button" 
                                class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-royal-500 focus:ring-offset-2 focus:ring-offset-dark-800 hover:ring-2 hover:ring-royal-400/50 transition-all duration-200"
                                aria-expanded="false"
                                aria-haspopup="true"
                            >
                                <span class="sr-only">Open user menu</span>
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-royal-500 to-cyan-500 flex items-center justify-center shadow-lg hover:shadow-royal-500/25 transition-all duration-200">
                                    <span class="text-sm font-bold text-white">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                </div>
                                <span class="ml-3 text-sm text-gray-300 font-medium">{{ auth()->user()->name }}</span>
                                <span class="ml-2 px-2.5 py-1 text-xs font-semibold rounded-full {{ auth()->user()->role === 'admin' ? 'bg-royal-500/20 text-royal-400 border border-royal-500/30' : 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30' }}">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                                <svg class="ml-2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div 
                                x-show="userMenuOpen"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 z-10 mt-3 w-56 origin-top-right rounded-xl bg-dark-800/95 backdrop-blur-sm py-2 shadow-2xl ring-1 ring-white/10 border border-dark-700 focus:outline-none"
                                role="menu"
                                aria-orientation="vertical"
                            >
                                <div class="px-4 py-3 border-b border-dark-700">
                                    <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                                </div>
                                
                                <a href="{{ route('profile') }}" class="group flex items-center px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200" role="menuitem">
                                    <svg class="w-4 h-4 mr-3 text-gray-400 group-hover:text-royal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Your Profile
                                </a>
                                
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200" role="menuitem">
                                        <svg class="w-4 h-4 mr-3 text-gray-400 group-hover:text-royal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                        Admin Dashboard
                                    </a>
                                @endif
                                
                                <div class="border-t border-dark-700 mt-2 pt-2">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="group flex items-center w-full px-4 py-2.5 text-sm text-gray-300 hover:text-red-400 hover:bg-red-500/10 transition-all duration-200" role="menuitem">
                                            <svg class="w-4 h-4 mr-3 text-gray-400 group-hover:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            Sign out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-dark-700/50">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                Login
                            </span>
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-royal-600 to-royal-700 text-white hover:from-royal-500 hover:to-royal-600 px-6 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:ring-offset-2 focus:ring-offset-dark-800 shadow-lg hover:shadow-royal-500/25">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                Register
                            </span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div 
            x-show="mobileMenuOpen"
            x-transition:enter="duration-200 ease-out"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="duration-150 ease-in"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="lg:hidden fixed inset-0 z-50 pt-16"
        >
            <div class="bg-dark-900/95 backdrop-blur-sm h-full">
                <div class="px-4 pt-4 pb-3 space-y-2 bg-dark-800/95 backdrop-blur-sm shadow-2xl border-t border-dark-700">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" 
                               class="block px-4 py-3 rounded-lg text-base font-medium text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200 {{ request()->routeIs('admin.*') ? 'text-royal-400 bg-royal-500/10 border border-royal-500/30' : '' }}">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    Admin Dashboard
                                </span>
                            </a>
                        @endif
                        
                        @if(auth()->user()->isUser())
                            <a href="{{ route('pentest.index') }}" 
                               class="block px-4 py-3 rounded-lg text-base font-medium text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200 {{ request()->routeIs('pentest.index') ? 'text-royal-400 bg-royal-500/10 border border-royal-500/30' : '' }}">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    My Requests
                                </span>
                            </a>
                            <a href="{{ route('pentest.history') }}" 
                               class="block px-4 py-3 rounded-lg text-base font-medium text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200 {{ request()->routeIs('pentest.history') ? 'text-royal-400 bg-royal-500/10 border border-royal-500/30' : '' }}">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    History
                                </span>
                            </a>
                            <a href="{{ route('pentest.create') }}" 
                               class="block px-4 py-3 rounded-lg text-base font-medium bg-gradient-to-r from-royal-600 to-royal-700 text-white hover:from-royal-500 hover:to-royal-600 transition-all duration-200">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    New Request
                                </span>
                            </a>
                        @endif

                        <!-- User Profile Section -->
                        <div class="border-t border-dark-600 pt-4 pb-3">
                            <div class="px-4">
                                <div class="text-base font-medium text-white">{{ auth()->user()->name }}</div>
                                <div class="text-sm font-medium text-gray-400">{{ auth()->user()->email }}</div>
                            </div>
                            <div class="mt-3 space-y-1">
                                <a href="{{ route('profile') }}" class="block px-4 py-2 rounded-lg text-base font-medium text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200">
                                    <span class="flex items-center">
                                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Your Profile
                                    </span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 rounded-lg text-base font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all duration-200">
                                        <span class="flex items-center">
                                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            Sign out
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-3 rounded-lg text-base font-medium text-gray-300 hover:text-white hover:bg-dark-700/50 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                Login
                            </span>
                        </a>
                        <a href="{{ route('register') }}" class="block px-4 py-3 rounded-lg text-base font-medium bg-gradient-to-r from-royal-600 to-royal-700 text-white hover:from-royal-500 hover:to-royal-600 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                Register
                            </span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="flex-1">
        @hasSection('hero')
            @yield('hero')
        @endif

        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            @hasSection('header')
                <div class="mb-8">
                    @yield('header')
                </div>
            @endif

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mb-6 rounded-md bg-success-50 p-4" role="alert">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-success-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-success-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-md bg-danger-50 p-4" role="alert">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-danger-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-danger-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Content -->
            @yield('content')
        </div>
    </main>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2" x-data="toastManager()">
        <!-- Toasts will be dynamically inserted here -->
    </div>

    <!-- Footer -->
    <footer class="bg-dark-800/95 backdrop-blur-sm border-t border-dark-700 relative z-10">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-sm text-gray-400">
                    © {{ date('Y') }} <span class="font-semibold text-royal-400">AutoPentest</span>. Professional security testing platform.
                </div>
                <div class="mt-4 md:mt-0 flex space-x-6">
                    <a href="#" class="text-sm text-gray-400 hover:text-royal-400 transition-colors duration-200">Privacy Policy</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-royal-400 transition-colors duration-200">Terms of Service</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-royal-400 transition-colors duration-200">Support</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>