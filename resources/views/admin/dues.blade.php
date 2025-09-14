@extends('layouts.admin')

@section('title', 'Dues & Payments - Choir Management')
@section('page-title', 'Dues & Payments')
@section('page-description', 'Manage member dues, payments, and financial tracking')

@section('content')
<!-- Financial Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Collected</p>
                <p class="text-3xl font-bold text-green-600">${{ number_format($duesData['financial_summary']['total_collected'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Outstanding</p>
                <p class="text-3xl font-bold text-red-600">${{ number_format($duesData['financial_summary']['outstanding'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Expected Total</p>
                <p class="text-3xl font-bold text-slate-800">${{ number_format($duesData['financial_summary']['expected_total'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Collection Rate</p>
                <p class="text-3xl font-bold text-purple-600">{{ $duesData['financial_summary']['collection_rate'] }}%</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Collection Progress -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-800">Collection Progress</h3>
        <div class="text-sm text-slate-600">
            ${{ number_format($duesData['financial_summary']['total_collected'], 2) }} of ${{ number_format($duesData['financial_summary']['expected_total'], 2) }}
        </div>
    </div>
    
    <div class="w-full bg-slate-200 rounded-full h-4 mb-4">
        <div class="bg-gradient-to-r from-green-500 to-green-600 h-4 rounded-full transition-all duration-500" 
             style="width: {{ $duesData['financial_summary']['collection_rate'] }}%"></div>
    </div>
    
    <div class="flex items-center justify-between text-sm text-slate-600">
        <span>{{ $duesData['financial_summary']['collection_rate'] }}% Complete</span>
        <span>${{ number_format($duesData['financial_summary']['outstanding'], 2) }} Remaining</span>
    </div>
</div>

<!-- Actions Bar -->
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center space-x-4">
        <div class="relative">
            <input type="text" placeholder="Search members..." class="pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <select class="border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option>All Status</option>
            <option>Paid</option>
            <option>Overdue</option>
            <option>Pending</option>
        </select>
    </div>
    <div class="flex items-center space-x-3">
        <button class="bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg font-medium hover:bg-slate-50 transition-colors duration-300">
            Export Report
        </button>
        <button class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
            Record Payment
        </button>
    </div>
</div>

<!-- Payment Records Table -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-200">
        <h3 class="text-lg font-semibold text-slate-800">Payment Records</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Member</th>
                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Amount</th>
                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Due Date</th>
                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Paid Date</th>
                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Status</th>
                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($duesData['payment_records'] as $record)
                <tr class="hover:bg-slate-50 transition-colors duration-200">
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">{{ substr($record['member'], 0, 1) }}</span>
                            </div>
                            <div class="font-medium text-slate-800">{{ $record['member'] }}</div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-semibold text-slate-800">${{ number_format($record['amount'], 2) }}</div>
                    </td>
                    <td class="py-4 px-6 text-slate-600">
                        {{ date('M j, Y', strtotime($record['due_date'])) }}
                    </td>
                    <td class="py-4 px-6 text-slate-600">
                        @if($record['paid_date'])
                            {{ date('M j, Y', strtotime($record['paid_date'])) }}
                        @else
                            <span class="text-slate-400">Not paid</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        @if($record['status'] == 'Paid')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                        @elseif($record['status'] == 'Overdue')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">Pending</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            @if($record['status'] != 'Paid')
                            <button class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full hover:bg-green-200 transition-colors duration-200">
                                Mark Paid
                            </button>
                            @endif
                            <button class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full hover:bg-blue-200 transition-colors duration-200">
                                Send Reminder
                            </button>
                            <button class="p-2 text-slate-600 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Payment Chart -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mt-8">
    <h3 class="text-lg font-semibold text-slate-800 mb-4">Payment Collection Trends</h3>
    <div class="w-full overflow-x-auto">
        <div style="width: 800px; height: 400px; min-width: 800px;">
            <canvas id="paymentChart" width="800" height="400"></canvas>
        </div>
    </div>
    <p class="text-sm text-slate-500 mt-4">*Optimized for desktop viewing - scroll horizontally on smaller screens</p>
</div>

<script>
// Payment Chart
const paymentCtx = document.getElementById('paymentChart').getContext('2d');
new Chart(paymentCtx, {
    type: 'bar',
    data: {
        labels: ['Sep 2023', 'Oct 2023', 'Nov 2023', 'Dec 2023', 'Jan 2024'],
        datasets: [{
            label: 'Collected ($)',
            data: [2800, 3100, 2950, 3250, 3250],
            backgroundColor: 'rgba(147, 51, 234, 0.8)',
            borderColor: 'rgb(147, 51, 234)',
            borderWidth: 1
        }, {
            label: 'Outstanding ($)',
            data: [1200, 900, 1050, 850, 850],
            backgroundColor: 'rgba(239, 68, 68, 0.8)',
            borderColor: 'rgb(239, 68, 68)',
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
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value;
                    }
                }
            }
        }
    }
});
</script>
@endsection