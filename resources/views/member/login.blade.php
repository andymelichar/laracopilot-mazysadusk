@extends('layouts.app')

@section('title', 'Member Portal Login - Harmony Voices Choir')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        <!-- Login Card -->
        <div class="bg-white/10 backdrop-blur-md rounded-3xl shadow-2xl border border-white/20 p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 choir-gradient rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Member Portal</h1>
                <p class="text-blue-200">Access your choir dashboard</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('member.login') }}" class="space-y-6">
                @csrf
                
                @if(session('error'))
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-blue-200 mb-2">Email Address</label>
                    <input type="email" name="email" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" 
                           placeholder="Enter your email">
                </div>

                <div>
                    <label class="block text-sm font-medium text-blue-200 mb-2">Magic Access Code</label>
                    <input type="text" name="magic_code" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" 
                           placeholder="Enter your magic code">
                    <p class="text-xs text-blue-300 mt-1">Check your email for your personal access code</p>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt mr-2"></i>Access Member Portal
                </button>
            </form>

            <!-- Demo Credentials -->
            <div class="mt-8 p-6 bg-white/5 rounded-2xl border border-white/10">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-key text-blue-400 mr-2"></i>
                    Demo Access
                </h3>
                <div class="space-y-3 text-sm">
                    @foreach($memberUsers as $user)
                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-blue-200 font-medium">{{ $user['name'] }}</span>
                            <span class="text-xs bg-blue-500/30 text-blue-200 px-2 py-1 rounded-full">{{ $user['voice_part'] }}</span>
                        </div>
                        <div class="text-white font-mono text-xs">
                            <div>Email: {{ $user['email'] }}</div>
                            <div>Code: {{ $user['magic_code'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-blue-200 text-sm mb-2">Need help accessing your account?</p>
                <a href="#" class="text-blue-300 hover:text-white transition-colors duration-300 text-sm">Contact choir administration</a>
            </div>

            <!-- Back to Website -->
            <div class="mt-6 text-center">
                <a href="/" class="text-blue-200 hover:text-white transition-colors duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Website
                </a>
            </div>
        </div>
    </div>
</div>
@endsection