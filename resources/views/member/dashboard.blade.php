@extends('layouts.app')

@section('title', 'Member Dashboard - Harmony Voices Choir')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50 p-8 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800 mb-2">
                        Welcome back, {{ session('member_user')['name'] }}!
                    </h1>
                    <div class="flex items-center space-x-4 text-slate-600">
                        <span class="flex items-center">
                            <i class="fas fa-music mr-2 text-purple-500"></i>
                            {{ session('member_user')['voice_part'] }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-id-card mr-2 text-blue-500"></i>
                            Member ID: {{ session('member_user')['id'] }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-chart-line mr-2 text-green-500"></i>
                            {{ session('member_user')['attendance_rate'] }}% Attendance
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <form method="POST" action="{{ route('member.logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <a href="{{ route('member.music') }}" class="bg-gradient-to-br from-purple-500 to-blue-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-music text-white text-xl"></i>
                    </div>
                    <i class="fas fa-arrow-right text-white/70"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Music Library</h3>
                <p class="text-purple-100 text-sm">Access sheet music and learning tracks</p>
            </a>

            <a href="{{ route('member.attendance') }}" class="bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-white text-xl"></i>
                    </div>
                    <i class="fas fa-arrow-right text-white/70"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Attendance</h3>
                <p class="text-green-100 text-sm">View history and report absences</p>
            </a>

            <a href="{{ route('member.payments') }}" class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-credit-card text-white text-xl"></i>
                    </div>
                    <i class="fas fa-arrow-right text-white/70"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Payments</h3>
                <p class="text-orange-100 text-sm">Manage dues and payment history</p>
            </a>

            <a href="{{ route('member.profile') }}" class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user text-white text-xl"></i>
                    </div>
                    <i class="fas fa-arrow-right text-white/70"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Profile</h3>
                <p class="text-blue-100 text-sm">Update personal information</p>
            </a>
        </div>

        <!-- Main Dashboard Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Upcoming Rehearsals -->
            <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-calendar-alt text-blue-500 mr-3"></i>
                        Upcoming Rehearsals
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($memberData['upcoming_rehearsals'] as $rehearsal)
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-4 border border-blue-100">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-semibold text-slate-800">{{ $rehearsal['type'] }}</h3>
                                <span class="text-sm bg-blue-100 text-blue-600 px-2 py-1 rounded-full">
                                    {{ date('M j', strtotime($rehearsal['date'])) }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-4 text-sm text-slate-600">
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-1 text-blue-400"></i>
                                    {{ $rehearsal['time'] }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-map-marker-alt mr-1 text-blue-400"></i>
                                    Music Hall
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-history text-green-500 mr-3"></i>
                        Recent Attendance
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($memberData['recent_attendance'] as $attendance)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                            <div>
                                <div class="font-medium text-slate-800">{{ $attendance['type'] }}</div>
                                <div class="text-sm text-slate-600">{{ date('M j, Y', strtotime($attendance['date'])) }}</div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $attendance['status'] === 'Present' ? 'bg-green-100 text-green-700' : ($attendance['status'] === 'Late' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $attendance['status'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Overall Attendance Rate</span>
                            <span class="font-bold text-green-600">{{ session('member_user')['attendance_rate'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Music -->
        <div class="mt-8">
            <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-music text-purple-500 mr-3"></i>
                        Current Music Assignments
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($memberData['current_music'] as $piece)
                        <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-6 border border-slate-100 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-blue-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-audio text-white"></i>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full {{ $piece['status'] === 'Performance Ready' ? 'bg-green-100 text-green-600' : ($piece['status'] === 'Review' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600') }}">
                                    {{ $piece['status'] }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-slate-800 mb-1">{{ $piece['title'] }}</h3>
                            <p class="text-slate-600 text-sm mb-4">{{ $piece['composer'] }}</p>
                            <a href="{{ route('member.music') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium transition-colors duration-200">
                                View Materials <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Status -->
        <div class="mt-8">
            <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50 p-6">
                <h2 class="text-xl font-semibold text-slate-800 mb-6 flex items-center">
                    <i class="fas fa-user-circle text-blue-500 mr-3"></i>
                    Account Status
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-slate-800">Membership</h3>
                        <p class="text-green-600 font-medium">Active</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold">{{ session('member_user')['attendance_rate'] }}%</span>
                        </div>
                        <h3 class="font-semibold text-slate-800">Attendance</h3>
                        <p class="text-blue-600 font-medium">Excellent</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-{{ session('member_user')['dues_balance'] > 0 ? 'red' : 'green' }}-400 to-{{ session('member_user')['dues_balance'] > 0 ? 'red' : 'green' }}-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-{{ session('member_user')['dues_balance'] > 0 ? 'exclamation' : 'check' }} text-white text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-slate-800">Dues</h3>
                        <p class="text-{{ session('member_user')['dues_balance'] > 0 ? 'red' : 'green' }}-600 font-medium">
                            {{ session('member_user')['dues_balance'] > 0 ? '$'.number_format(session('member_user')['dues_balance'], 2).' Due' : 'Current' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection