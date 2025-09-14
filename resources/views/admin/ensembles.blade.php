@extends('layouts.admin')

@section('title', 'Ensembles Management - Choir Management')
@section('page-title', 'Ensembles Management')
@section('page-description', 'Manage choir ensembles, schedules, and member assignments')

@section('content')
<!-- Quick Actions -->
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center space-x-4">
        <div class="relative">
            <input type="text" placeholder="Search ensembles..." class="pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <select class="border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option>All Status</option>
            <option>Active</option>
            <option>Inactive</option>
        </select>
    </div>
    <button class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
        Create New Ensemble
    </button>
</div>

<!-- Ensembles Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8 mb-8">
    @foreach($ensemblesData['ensembles'] as $ensemble)
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300">
        <!-- Ensemble Header -->
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-white/20">
                    {{ $ensemble['status'] }}
                </span>
            </div>
            <h3 class="text-xl font-bold mb-2">{{ $ensemble['name'] }}</h3>
            <p class="text-purple-100">{{ $ensemble['members'] }} members</p>
        </div>

        <!-- Ensemble Details -->
        <div class="p-6">
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-slate-600">Director</div>
                        <div class="font-medium text-slate-800">{{ $ensemble['director'] }}</div>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-slate-600">Rehearsal Schedule</div>
                        <div class="font-medium text-slate-800">{{ $ensemble['rehearsal_day'] }}s</div>
                        <div class="text-sm text-slate-500">{{ $ensemble['rehearsal_time'] }}</div>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-slate-600">Member Count</div>
                        <div class="font-medium text-slate-800">{{ $ensemble['members'] }} active singers</div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 mt-6 pt-6 border-t border-slate-200">
                <button class="flex-1 bg-purple-100 text-purple-700 px-4 py-2 rounded-lg hover:bg-purple-200 transition-colors duration-200 font-medium text-sm">
                    View Members
                </button>
                <button class="flex-1 bg-slate-100 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-200 transition-colors duration-200 font-medium text-sm">
                    Edit Details
                </button>
                <button class="p-2 text-slate-600 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Ensemble Statistics -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Member Distribution -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Member Distribution by Ensemble</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 350px; min-width: 500px;">
                <canvas id="memberDistributionChart" width="500" height="350"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Optimized for desktop viewing - scroll horizontally on smaller screens</p>
    </div>

    <!-- Rehearsal Schedule Overview -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Weekly Rehearsal Schedule</h3>
        <div class="space-y-4">
            @foreach(['Tuesday', 'Thursday', 'Saturday'] as $index => $day)
            @php
                $ensemble = $ensemblesData['ensembles'][$index];
            @endphp
            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">{{ substr($day, 0, 1) }}</span>
                    </div>
                    <div>
                        <div class="font-medium text-slate-800">{{ $day }}</div>
                        <div class="text-sm text-slate-600">{{ $ensemble['rehearsal_time'] }}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-medium text-slate-800">{{ $ensemble['name'] }}</div>
                    <div class="text-sm text-slate-500">{{ $ensemble['members'] }} members</div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Add New Rehearsal Button -->
        <button class="w-full mt-6 p-4 border-2 border-dashed border-slate-300 rounded-xl text-slate-500 hover:border-purple-300 hover:text-purple-600 transition-colors duration-200">
            <div class="flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span>Add New Rehearsal Time</span>
            </div>
        </button>
    </div>
</div>

<!-- Upcoming Events for Ensembles -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mt-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-800">Upcoming Ensemble Events</h3>
        <button class="text-purple-600 hover:text-purple-700 font-medium">View Calendar</button>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="border border-slate-200 rounded-xl p-4 hover:border-purple-300 transition-colors duration-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-medium text-slate-800">Spring Concert Rehearsal</div>
                    <div class="text-sm text-slate-500">Main Choir</div>
                </div>
            </div>
            <div class="text-sm text-slate-600 mb-2">January 18, 2024 • 7:00 PM</div>
            <div class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-full inline-block">Extra Rehearsal</div>
        </div>

        <div class="border border-slate-200 rounded-xl p-4 hover:border-purple-300 transition-colors duration-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                    </svg>
                </div>
                <div>
                    <div class="font-medium text-slate-800">Chamber Music Workshop</div>
                    <div class="text-sm text-slate-500">Chamber Choir</div>
                </div>
            </div>
            <div class="text-sm text-slate-600 mb-2">January 20, 2024 • 6:30 PM</div>
            <div class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full inline-block">Regular Practice</div>
        </div>

        <div class="border border-slate-200 rounded-xl p-4 hover:border-purple-300 transition-colors duration-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-medium text-slate-800">Youth Performance Prep</div>
                    <div class="text-sm text-slate-500">Youth Chorus</div>
                </div>
            </div>
            <div class="text-sm text-slate-600 mb-2">January 22, 2024 • 10:00 AM</div>
            <div class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-full inline-block">Performance Prep</div>
        </div>
    </div>
</div>

<script>
// Member Distribution Chart
const memberCtx = document.getElementById('memberDistributionChart').getContext('2d');
new Chart(memberCtx, {
    type: 'bar',
    data: {
        labels: ['Main Choir', 'Chamber Choir', 'Youth Chorus'],
        datasets: [{
            label: 'Members',
            data: [32, 12, 18],
            backgroundColor: [
                'rgba(147, 51, 234, 0.8)',
                'rgba(79, 70, 229, 0.8)',
                'rgba(99, 102, 241, 0.8)'
            ],
            borderColor: [
                'rgb(147, 51, 234)',
                'rgb(79, 70, 229)',
                'rgb(99, 102, 241)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection