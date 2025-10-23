@extends('layouts.app')

@section('title', 'Profile - AutoPentest')

@section('content')
<div class="min-h-screen bg-dark-900 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute inset-0 bg-dark-grid opacity-10"></div>
    
    <div class="max-w-2xl mx-auto space-y-8 relative z-10">
        <div class="text-center">
            <h2 class="text-3xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                User Profile
            </h2>
            <p class="mt-2 text-gray-400">
                Manage your account settings and personal information
            </p>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-green-500/10 border border-green-500/30 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-300">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-500/10 border border-red-500/30 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-300">
                            There were errors with your submission
                        </h3>
                        <div class="mt-2 text-sm text-red-400">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Profile Form -->
        <div class="bg-dark-800/50 backdrop-blur-sm shadow-2xl rounded-2xl border border-dark-700 p-8">
            <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- User Avatar & Info -->
                <div class="flex items-center space-x-6 pb-6 border-b border-dark-600">
                    <div class="h-20 w-20 rounded-full bg-gradient-to-br from-royal-500 to-royal-700 flex items-center justify-center shadow-lg">
                        <span class="text-2xl font-bold text-white">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-white">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-400">{{ auth()->user()->email }}</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium mt-2 {{ auth()->user()->role === 'admin' ? 'bg-royal-500/20 text-royal-400 border border-royal-500/30' : 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30' }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
                
                <!-- Name Input -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-300">Full Name</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input 
                            id="name" 
                            name="name" 
                            type="text" 
                            required 
                            value="{{ old('name', auth()->user()->name) }}"
                            class="block w-full pl-10 pr-3 py-3 bg-dark-700/50 border border-dark-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:border-transparent transition-all duration-200 hover:bg-dark-700/70 @error('name') border-red-500 @enderror" 
                            placeholder="Enter your full name"
                        >
                    </div>
                    @error('name')
                        <p class="text-red-400 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-300">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            required 
                            value="{{ old('email', auth()->user()->email) }}"
                            class="block w-full pl-10 pr-3 py-3 bg-dark-700/50 border border-dark-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:border-transparent transition-all duration-200 hover:bg-dark-700/70 @error('email') border-red-500 @enderror" 
                            placeholder="Enter your email address"
                        >
                    </div>
                    @error('email')
                        <p class="text-red-400 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                @if(auth()->user()->isUser())
                <!-- User Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-6 border-t border-dark-600">
                    <div class="bg-dark-700/30 rounded-xl p-4 border border-dark-600">
                        <div class="flex items-center">
                            <div class="p-2 bg-cyan-500/20 rounded-lg">
                                <svg class="h-5 w-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-400">Total Requests</p>
                                <p class="text-lg font-semibold text-white">{{ auth()->user()->pentestRequests()->count() }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-dark-700/30 rounded-xl p-4 border border-dark-600">
                        <div class="flex items-center">
                            <div class="p-2 bg-yellow-500/20 rounded-lg">
                                <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-400">Pending</p>
                                <p class="text-lg font-semibold text-yellow-400">{{ auth()->user()->pentestRequests()->where('status', 'pending')->count() }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-dark-700/30 rounded-xl p-4 border border-dark-600">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-500/20 rounded-lg">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-400">Completed</p>
                                <p class="text-lg font-semibold text-green-400">{{ auth()->user()->pentestRequests()->where('status', 'completed')->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Submit Button -->
                <div class="flex justify-between items-center pt-6">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('pentest.index') }}" 
                       class="text-gray-400 hover:text-white transition-colors duration-200 flex items-center">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Dashboard
                    </a>
                    <button 
                        type="submit" 
                        class="bg-gradient-to-r from-royal-600 to-royal-700 text-white hover:from-royal-500 hover:to-royal-600 px-8 py-3 rounded-xl text-sm font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:ring-offset-2 focus:ring-offset-dark-800 shadow-lg hover:shadow-royal-500/25"
                    >
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection