@extends('layouts.admin')

@section('title', 'Reports & Analytics - Admin Panel')
@section('page-title', 'Reports & Analytics')
@section('page-description', 'Generate comprehensive reports and analyze choir data')

@section('content')
<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Reports Generated</p>
                <p class="text-3xl font-bold text-slate-800">{{ $reportsData['quick_stats']['reports_generated'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-bar text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Data Exports</p>
                <p class="text-3xl font-bold text-slate-800">{{ $reportsData['quick_stats']['data_exports'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-download text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Custom Reports</p>
                <p class="text-3xl font-bold text-slate-800">{{ $reportsData['quick_stats']['custom_reports'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-cogs text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Scheduled Reports</p>
                <p class="text-3xl font-bold text-slate-800">{{ $reportsData['quick_stats']['scheduled_reports'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Available Reports -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-file-alt text-blue-500 mr-3"></i>
                Available Reports
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-6">
                @foreach($reportsData['available_reports'] as $category => $reports)
                <div>
                    <h3 class="font-semibold text-slate-700 mb-3 flex items-center">
                        @if($category === 'Member Reports')
                            <i class="fas fa-users text-purple-500 mr-2"></i>
                        @elseif($category === 'Financial Reports')
                            <i class="fas fa-dollar-sign text-green-500 mr-2"></i>
                        @elseif($category === 'Attendance Reports')
                            <i class="fas fa-calendar-check text-blue-500 mr-2"></i>
                        @else
                            <i class="fas fa-music text-orange-500 mr-2"></i>
                        @endif
                        {{ $category }}
                    </h3>
                    <div class="space-y-2">
                        @foreach($reports as $report)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors duration-200">
                            <span class="text-slate-700">{{ $report }}</span>
                            <button class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-3 py-1 rounded text-sm font-semibold transition-all duration-300">
                                Generate
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Custom Report Builder -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-cogs text-purple-500 mr-3"></i>
                Custom Report Builder
            </h2>
        </div>
        <div class="p-6">
            <form class="space-y-6">
                <!-- Report Type -->
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Report Type</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Select report type...</option>
                        <option value="member">Member Analysis</option>
                        <option value="attendance">Attendance Analysis</option>
                        <option value="financial">Financial Analysis</option>
                        <option value="music">Music Library Analysis</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">Start Date</label>
                        <input type="date" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">End Date</label>
                        <input type="date" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Filters -->
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Filters</label>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">Active members only</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">Include financial data</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">Group by voice part</span>
                        </label>
                    </div>
                </div>

                <!-- Output Format -->
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Output Format</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="format" value="pdf" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">PDF</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="format" value="excel" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">Excel</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="format" value="csv" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">CSV</span>
                        </label>
                    </div>
                </div>

                <!-- Generate Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-chart-bar mr-2"></i>Generate Custom Report
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Recent Exports -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-history text-green-500 mr-3"></i>
                Recent Exports
            </h2>
            <button class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-download mr-2"></i>Export All Data
            </button>
        </div>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Report Name</th>
                        <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Generated Date</th>
                        <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Format</th>
                        <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Size</th>
                        <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reportsData['recent_exports'] as $export)
                    <tr class="hover:bg-slate-50 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file text-white text-sm"></i>
                                </div>
                                <span class="font-medium text-slate-800">{{ $export['report'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ date('M j, Y', strtotime($export['date'])) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700 uppercase">
                                {{ $export['format'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ rand(100, 999) }} KB
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="text-green-600 hover:text-green-800 transition-colors duration-200" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800 transition-colors duration-200" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection