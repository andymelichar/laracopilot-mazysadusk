@extends('layouts.admin')

@section('title', 'Attendance Management - Admin Panel')
@section('page-title', 'Attendance Management')
@section('page-description', 'Track rehearsal attendance and manage absence requests')

@section('content')
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Overall Rate</p>
                <p class="text-3xl font-bold text-slate-800">{{ $attendanceData['overall_rate'] }}%</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">This Week</p>
                <p class="text-3xl font-bold text-slate-800">{{ $attendanceData['this_week_rate'] }}%</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-week text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Last Rehearsal</p>
                <p class="text-3xl font-bold text-slate-800">{{ $attendanceData['last_rehearsal']['present'] }}</p>
                <p class="text-sm text-slate-600">of {{ $attendanceData['last_rehearsal']['present'] + $attendanceData['last_rehearsal']['absent'] + $attendanceData['last_rehearsal']['late'] + $attendanceData['last_rehearsal']['excused'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Pending Requests</p>
                <p class="text-3xl font-bold text-slate-800">{{ count($attendanceData['pending_absences']) }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Recent Rehearsals -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-history text-blue-500 mr-3"></i>
                Recent Rehearsals
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($attendanceData['recent_rehearsals'] as $rehearsal)
                <div class="bg-slate-50 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="font-semibold text-slate-800">{{ $rehearsal['type'] }}</h3>
                            <p class="text-sm text-slate-600">{{ date('F j, Y', strtotime($rehearsal['date'])) }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-slate-800">{{ $rehearsal['attendance_rate'] }}</div>
                            <div class="text-sm text-slate-600">{{ $rehearsal['present'] }}/{{ $rehearsal['total'] }}</div>
                        </div>
                    </div>
                    
                    <!-- Attendance Bar -->
                    <div class="w-full bg-slate-200 rounded-full h-3">
                        <div class="h-3 rounded-full {{ floatval(str_replace('%', '', $rehearsal['attendance_rate'])) >= 90 ? 'bg-green-500' : (floatval(str_replace('%', '', $rehearsal['attendance_rate'])) >= 75 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                             style="width: {{ $rehearsal['attendance_rate'] }}"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Attendance Analytics Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-chart-bar text-purple-500 mr-3"></i>
                Attendance Trends
            </h2>
        </div>
        <div class="p-6">
            <!-- Fixed Dimension Chart Container -->
            <div class="w-full overflow-x-auto">
                <div style="width: 500px; height: 300px; min-width: 500px;">
                    <canvas id="attendanceChart" width="500" height="300"></canvas>
                </div>
            </div>
            <p class="text-sm text-slate-500 mt-4 text-center">*Optimized for desktop viewing</p>
        </div>
    </div>
</div>

<!-- Pending Absence Requests -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 mb-8">
    <div class="p-6 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-exclamation-circle text-orange-500 mr-3"></i>
                Pending Absence Requests
            </h2>
            <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                {{ count($attendanceData['pending_absences']) }} pending
            </span>
        </div>
    </div>
    <div class="p-6">
        @if(count($attendanceData['pending_absences']) > 0)
        <div class="space-y-4">
            @foreach($attendanceData['pending_absences'] as $absence)
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-slate-800">{{ $absence['member'] }}</h3>
                        <p class="text-sm text-slate-600">{{ date('F j, Y', strtotime($absence['date'])) }}</p>
                        <p class="text-sm text-slate-600 mt-1">Reason: {{ $absence['reason'] }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors duration-200">
                            <i class="fas fa-check mr-1"></i>Approve
                        </button>
                        <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors duration-200">
                            <i class="fas fa-times mr-1"></i>Deny
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-check-circle text-green-500 text-4xl mb-4"></i>
            <p class="text-slate-600">No pending absence requests</p>
        </div>
        @endif
    </div>
</div>

<!-- Upcoming Rehearsals -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-calendar-plus text-green-500 mr-3"></i>
                Upcoming Rehearsals
            </h2>
            <button class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i>Schedule Rehearsal
            </button>
        </div>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($attendanceData['upcoming_rehearsals'] as $rehearsal)
            <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-6 border border-slate-100 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-music text-white"></i>
                    </div>
                    <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full font-medium">
                        {{ $rehearsal['type'] }}
                    </span>
                </div>
                <h3 class="font-semibold text-slate-800 mb-2">{{ $rehearsal['type'] }}</h3>
                <div class="space-y-1 text-sm text-slate-600">
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2 text-purple-400"></i>
                        {{ date('M j, Y', strtotime($rehearsal['date'])) }}
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2 text-purple-400"></i>
                        {{ $rehearsal['time'] }}
                    </div>
                </div>
                <button class="w-full mt-4 bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                    Take Attendance
                </button>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
// Attendance Trends Chart
const ctx = document.getElementById('attendanceChart').getContext('2d');
const attendanceChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_map(function($r) { return date('M j', strtotime($r['date'])); }, $attendanceData['recent_rehearsals'])) !!},
        datasets: [{
            label: 'Attendance Rate',
            data: {!! json_encode(array_map(function($r) { return floatval(str_replace('%', '', $r['attendance_rate'])); }, $attendanceData['recent_rehearsals'])) !!},
            borderColor: 'rgba(147, 51, 234, 1)',
            backgroundColor: 'rgba(147, 51, 234, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>
@endsection