@extends('layouts.admin')

@section('title', 'Financial Management - Admin Panel')
@section('page-title', 'Financial Management')
@section('page-description', 'Track dues, payments, and financial reporting')

@section('content')
<!-- Financial Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Revenue</p>
                <p class="text-3xl font-bold text-slate-800">${{ number_format($financesData['total_revenue'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Outstanding Dues</p>
                <p class="text-3xl font-bold text-slate-800">${{ number_format($financesData['outstanding_dues'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">This Month</p>
                <p class="text-3xl font-bold text-slate-800">${{ number_format($financesData['collected_this_month'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Payment Plans</p>
                <p class="text-3xl font-bold text-slate-800">{{ $financesData['payment_plans_active'] }}</p>
                <p class="text-sm text-blue-600">Active</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-credit-card text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Revenue Breakdown -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-chart-pie text-green-500 mr-3"></i>
                Revenue Breakdown
            </h2>
        </div>
        <div class="p-6">
            <!-- Fixed Dimension Chart Container -->
            <div class="w-full overflow-x-auto">
                <div style="width: 400px; height: 300px; min-width: 400px; margin: 0 auto;">
                    <canvas id="revenueChart" width="400" height="300"></canvas>
                </div>
            </div>
            <p class="text-sm text-slate-500 mt-4 text-center">*Optimized for desktop viewing</p>
            
            <!-- Revenue Details -->
            <div class="space-y-3 mt-6">
                @foreach($financesData['financial_summary'] as $category => $amount)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                    <span class="text-slate-700 capitalize">{{ str_replace('_', ' ', $category) }}</span>
                    <span class="font-semibold {{ $amount < 0 ? 'text-red-600' : 'text-green-600' }}">
                        ${{ number_format(abs($amount), 2) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-credit-card text-blue-500 mr-3"></i>
                Payment Methods
            </h2>
        </div>
        <div class="p-6">
            <!-- Fixed Dimension Chart Container -->
            <div class="w-full overflow-x-auto">
                <div style="width: 400px; height: 300px; min-width: 400px; margin: 0 auto;">
                    <canvas id="paymentMethodsChart" width="400" height="300"></canvas>
                </div>
            </div>
            <p class="text-sm text-slate-500 mt-4 text-center">*Optimized for desktop viewing</p>
            
            <!-- Payment Method Stats -->
            <div class="space-y-3 mt-6">
                @foreach($financesData['payment_methods'] as $method => $percentage)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                    <span class="text-slate-700">{{ $method }}</span>
                    <span class="font-semibold text-blue-600">{{ $percentage }}%</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Recent Payments -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 mb-8">
    <div class="p-6 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-history text-purple-500 mr-3"></i>
                Recent Payments
            </h2>
            <button class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i>Record Payment
            </button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Member</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Amount</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Method</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Type</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Date</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Status</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($financesData['recent_payments'] as $payment)
                <tr class="hover:bg-slate-50 transition-colors duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-purple-400 to-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">{{ substr($payment['member'], 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-slate-800">{{ $payment['member'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-green-600">${{ number_format($payment['amount'], 2) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-slate-600">{{ $payment['method'] }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700">
                            {{ $payment['type'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-slate-600">{{ date('M j, Y', strtotime($payment['date'])) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $payment['status'] === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $payment['status'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors duration-200" title="Receipt">
                                <i class="fas fa-receipt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Outstanding Balances -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                Outstanding Balances
            </h2>
            <button class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-envelope mr-2"></i>Send Reminders
            </button>
        </div>
    </div>
    <div class="p-6">
        <div class="space-y-4">
            @foreach($financesData['outstanding_balances'] as $balance)
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-slate-800">{{ $balance['member'] }}</h3>
                        <p class="text-sm text-slate-600">
                            Overdue: {{ $balance['overdue_days'] }} days
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-xl font-bold text-red-600">${{ number_format($balance['amount'], 2) }}</div>
                        <div class="flex items-center space-x-2 mt-2">
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm font-semibold transition-colors duration-200">
                                Contact
                            </button>
                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm font-semibold transition-colors duration-200">
                                Payment Plan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
// Revenue Breakdown Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_map('ucwords', array_map(function($k) { return str_replace('_', ' ', $k); }, array_keys($financesData['financial_summary'])))) !!},
        datasets: [{
            data: {!! json_encode(array_map('abs', array_values($financesData['financial_summary']))) !!},
            backgroundColor: [
                'rgba(34, 197, 94, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(168, 85, 247, 0.8)',
                'rgba(239, 68, 68, 0.8)'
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
                    padding: 15,
                    usePointStyle: true
                }
            }
        }
    }
});

// Payment Methods Chart
const methodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
const paymentMethodsChart = new Chart(methodsCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($financesData['payment_methods'])) !!},
        datasets: [{
            data: {!! json_encode(array_values($financesData['payment_methods'])) !!},
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(168, 85, 247, 0.8)'
            ],
            borderWidth: 0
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