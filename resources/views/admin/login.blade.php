@extends('layouts.app')

@section('title', 'Admin Login - Harmony Voices Choir')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-blue-900 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        <!-- Login Card -->
        <div class="bg-white/10 backdrop-blur-md rounded-3xl shadow-2xl border border-white/20 p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 choir-gradient rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Admin Login</h1>
                <p class="text-purple-200">Harmony Voices Choir Management</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                @csrf
                
                @if(session('error'))
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-purple-200 mb-2">Email Address</label>
                    <input type="email" name="email" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300" 
                           placeholder="Enter your admin email">
                </div>

                <div>
                    <label class="block text-sm font-medium text-purple-200 mb-2">Password</label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300" 
                           placeholder="Enter your password">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-blue-600 hover:from-purple-600 hover:to-blue-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login to Admin Panel
                </button>
            </form>

            <!-- Demo Credentials -->
            <div class="mt-8 p-6 bg-white/5 rounded-2xl border border-white/10">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-key text-purple-400 mr-2"></i>
                    Demo Credentials
                </h3>
                <div class="space-y-3 text-sm">
                    @foreach($adminUsers as $user)
                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-purple-200 font-medium">{{ $user['role'] }}</span>
                            <span class="text-xs bg-purple-500/30 text-purple-200 px-2 py-1 rounded-full">{{ $user['permissions'] }}</span>
                        </div>
                        <div class="text-white font-mono text-xs">
                            <div>Email: {{ $user['email'] }}</div>
                            <div>Password: {{ $user['password'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Back to Website -->
            <div class="mt-6 text-center">
                <a href="/" class="text-purple-200 hover:text-white transition-colors duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Website
                </a>
            </div>
        </div>
    </div>
</div>
@endsection