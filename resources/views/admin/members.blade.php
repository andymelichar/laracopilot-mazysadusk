@extends('layouts.admin')

@section('title', 'Members Management - Admin Panel')
@section('page-title', 'Members Management')
@section('page-description', 'Manage choir members, voice parts, and membership status')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Members</p>
                <p class="text-3xl font-bold text-slate-800">{{ $membersData['total_members'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Active Members</p>
                <p class="text-3xl font-bold text-slate-800">{{ $membersData['active_members'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-check text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">New This Month</p>
                <p class="text-3xl font-bold text-slate-800">{{ $membersData['new_this_month'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-plus text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Inactive</p>
                <p class="text-3xl font-bold text-slate-800">{{ $membersData['inactive_members'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-times text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <!-- Header with Actions -->
    <div class="p-6 border-b border-slate-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <h2 class="text-xl font-semibold text-slate-800">Member Directory</h2>
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                <button class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Add Member
                </button>
                <button class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-upload mr-2"></i>Import
                </button>
                <button class="bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="p-6 border-b border-slate-100 bg-slate-50">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Search Members</label>
                <div class="relative">
                    <input type="text" placeholder="Search by name or email..." class="w-full px-4 py-2 pl-10 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                </div>
            </div>

            <!-- Voice Part Filter -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Voice Part</label>
                <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @foreach($membersData['voice_parts'] as $part)
                    <option value="{{ strtolower($part) }}">{{ $part }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Status</label>
                <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @foreach($membersData['status_options'] as $status)
                    <option value="{{ strtolower($status) }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dues Filter -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Dues Status</label>
                <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @foreach($membersData['dues_options'] as $dues)
                    <option value="{{ strtolower($dues) }}">{{ $dues }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Member</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Voice Part</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Contact</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Status</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Dues</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Attendance</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($membersData['members'] as $member)
                <tr class="hover:bg-slate-50 transition-colors duration-200">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">{{ substr($member['name'], 0, 1) }}</span>
                            </div>
                            <div>
                                <div class="font-medium text-slate-800">{{ $member['name'] }}</div>
                                <div class="text-sm text-slate-500">ID: {{ $member['id'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $voiceColors = [
                                'Soprano' => 'bg-pink-100 text-pink-700',
                                'Alto' => 'bg-purple-100 text-purple-700',
                                'Tenor' => 'bg-blue-100 text-blue-700',
                                'Bass' => 'bg-green-100 text-green-700'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $voiceColors[$member['voice_part']] }}">
                            {{ $member['voice_part'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <div class="text-slate-800">{{ $member['email'] }}</div>
                            <div class="text-slate-500">{{ $member['phone'] }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $member['status'] === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $member['status'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $member['dues_status'] === 'Paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $member['dues_status'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-16 bg-slate-200 rounded-full h-2">
                                <div class="h-2 rounded-full {{ intval($member['attendance_rate']) >= 90 ? 'bg-green-500' : (intval($member['attendance_rate']) >= 70 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                     style="width: {{ $member['attendance_rate'] }}"></div>
                            </div>
                            <span class="text-sm text-slate-600">{{ $member['attendance_rate'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors duration-200">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-800 transition-colors duration-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-slate-100">
        <div class="flex items-center justify-between">
            <div class="text-sm text-slate-600">
                Showing 1 to {{ count($membersData['members']) }} of {{ $membersData['total_members'] }} members
            </div>
            <div class="flex items-center space-x-2">
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors duration-200">
                    Previous
                </button>
                <button class="px-3 py-2 bg-purple-600 text-white rounded-lg">1</button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors duration-200">
                    2
                </button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors duration-200">
                    Next
                </button>
            </div>
        </div>
    </div>
</div>
@endsection