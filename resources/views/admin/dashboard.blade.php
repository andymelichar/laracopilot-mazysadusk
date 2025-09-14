@extends('layouts.admin')

@section('title', 'Admin Dashboard - Harmony Voices Choir')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of choir management and key metrics')

@section('content')
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Total Members -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Members</p>
                <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['total_members'] }}</p>
                <p class="text-sm text-green-600 mt-1">
                    <i class="fas fa-arrow-up mr-1"></i>{{ $dashboardData['stats']['active_members'] }} active
                </p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-white text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Attendance Rate -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Attendance Rate</p>
                <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['attendance_rate'] }}%</p>
                <p class="text-sm text-green-600 mt-1">
                    <i class="fas fa-arrow-up mr-1"></i>Above target
                </p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-green-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-check text-white text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Pending Payments -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Pending Payments</p>
                <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['pending_payments'] }}</p>
                <p class="text-sm text-orange-600 mt-1">
                    <i class="fas fa-exclamation-circle mr-1"></i>Needs attention
                </p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-r from-orange-400 to-red-500 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-white text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Dashboard Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Recent Activity -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-clock text-blue-500 mr-3"></i>
                Recent Activity
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($dashboardData['recent_activity'] as $activity)
                <div class="flex items-center space-x-4 p-3 bg-slate-50 rounded-lg">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-bell text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-800">{{ $activity['action'] }}</p>
                        <p class="text-xs text-slate-600">
                            @if(isset($activity['member']))
                                {{ $activity['member'] }} • {{ $activity['time'] }}
                            @else
                                {{ $activity['piece'] }} • {{ $activity['time'] }}
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Voice Distribution Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-chart-pie text-purple-500 mr-3"></i>
                Voice Part Distribution
            </h2>
        </div>
        <div class="p-6">
            <!-- Fixed Dimension Chart Container -->
            <div class="w-full overflow-x-auto">
                <div style="width: 400px; height: 300px; min-width: 400px; margin: 0 auto;">
                    <canvas id="voiceChart" width="400" height="300"></canvas>
                </div>
            </div>
            <p class="text-sm text-slate-500 mt-4 text-center">*Optimized for desktop viewing</p>
            
            <!-- Voice Part Stats -->
            <div class="grid grid-cols-2 gap-4 mt-6">
                @php
                    $voiceColors = [
                        'Soprano' => 'from-pink-400 to-purple-500',
                        'Alto' => 'from-purple-400 to-blue-500',
                        'Tenor' => 'from-blue-400 to-green-500',
                        'Bass' => 'from-green-400 to-teal-500'
                    ];
                @endphp
                
                @foreach($dashboardData['voice_distribution'] as $part => $count)
                <div class="bg-gradient-to-r {{ $voiceColors[$part] }} rounded-lg p-3 text-white">
                    <div class="text-lg font-bold">{{ $count }}</div>
                    <div class="text-sm opacity-90">{{ $part }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Events -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-xl font-semibold text-slate-800 flex items-center">
            <i class="fas fa-calendar-alt text-green-500 mr-3"></i>
            Upcoming Events
        </h2>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($dashboardData['upcoming_events'] as $event)
            <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-6 border border-slate-100 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-music text-white"></i>
                    </div>
                    <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full font-medium">
                        {{ $event['type'] }}
                    </span>
                </div>
                <h3 class="font-semibold text-slate-800 mb-2">{{ $event['type'] }}</h3>
                <div class="space-y-1 text-sm text-slate-600">
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2 text-purple-400"></i>
                        {{ date('M j, Y', strtotime($event['date'])) }}
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2 text-purple-400"></i>
                        {{ $event['time'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
// Voice Distribution Chart
const ctx = document.getElementById('voiceChart').getContext('2d');
const voiceChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($dashboardData['voice_distribution'])) !!},
        datasets: [{
            data: {!! json_encode(array_values($dashboardData['voice_distribution'])) !!},
            backgroundColor: [
                'rgba(236, 72, 153, 0.8)', // Pink for Soprano
                'rgba(147, 51, 234, 0.8)', // Purple for Alto
                'rgba(59, 130, 246, 0.8)', // Blue for Tenor
                'rgba(16, 185, 129, 0.8)'  // Green for Bass
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        }
    }
});
</script>
@endsection