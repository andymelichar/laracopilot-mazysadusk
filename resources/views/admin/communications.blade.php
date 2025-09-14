@extends('layouts.admin')

@section('title', 'Communications - Admin Panel')
@section('page-title', 'Communications')
@section('page-description', 'Manage email templates and member communications')

@section('content')
<!-- Communication Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Emails Sent</p>
                <p class="text-3xl font-bold text-slate-800">{{ $communicationsData['communication_stats']['emails_sent'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-envelope text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Open Rate</p>
                <p class="text-3xl font-bold text-slate-800">{{ $communicationsData['communication_stats']['average_open_rate'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Active Templates</p>
                <p class="text-3xl font-bold text-slate-800">{{ $communicationsData['communication_stats']['active_templates'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-file-alt text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Scheduled</p>
                <p class="text-3xl font-bold text-slate-800">{{ $communicationsData['communication_stats']['scheduled_emails'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Email Templates -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                    <i class="fas fa-file-alt text-purple-500 mr-3"></i>
                    Email Templates
                </h2>
                <button class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-plus mr-2"></i>New Template
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($communicationsData['email_templates'] as $template)
                <div class="bg-slate-50 rounded-xl p-4 hover:bg-slate-100 transition-colors duration-200">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="font-semibold text-slate-800">{{ $template['name'] }}</h3>
                            <div class="flex items-center space-x-4 text-sm text-slate-600 mt-1">
                                <span class="flex items-center">
                                    <i class="fas fa-tag mr-1"></i>{{ $template['type'] }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-chart-bar mr-1"></i>{{ $template['usage_count'] }} uses
                                </span>
                            </div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $template['status'] === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $template['status'] }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Last used: {{ date('M j, Y', strtotime($template['last_used'])) }}</span>
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors duration-200" title="Preview">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-purple-600 hover:text-purple-800 transition-colors duration-200" title="Send">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Notification Settings -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-cog text-blue-500 mr-3"></i>
                Notification Settings
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-6">
                @foreach($communicationsData['notification_settings'] as $setting => $enabled)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                    <div>
                        <h3 class="font-medium text-slate-800 capitalize">{{ str_replace('_', ' ', $setting) }}</h3>
                        <p class="text-sm text-slate-600">
                            @switch($setting)
                                @case('rehearsal_reminders')
                                    Send automatic reminders before rehearsals
                                    @break
                                @case('payment_notifications')
                                    Notify members about due payments
                                    @break
                                @case('absence_confirmations')
                                    Confirm received absence requests
                                    @break
                                @case('music_updates')
                                    Alert about new music uploads
                                    @break
                                @case('performance_alerts')
                                    Notifications for upcoming performances
                                    @break
                            @endswitch
                        </p>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" {{ $enabled ? 'checked' : '' }} class="toggle-switch rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-6 pt-6 border-t border-slate-200">
                <button class="w-full bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>Save Settings
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Recent Communications -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 mb-8">
    <div class="p-6 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                <i class="fas fa-history text-green-500 mr-3"></i>
                Recent Communications
            </h2>
            <button class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-paper-plane mr-2"></i>Compose Email
            </button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Subject</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Recipients</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Sent Date</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Open Rate</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Type</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($communicationsData['recent_communications'] as $communication)
                <tr class="hover:bg-slate-50 transition-colors duration-200">
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-800">{{ $communication['subject'] }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-slate-600">{{ $communication['recipients'] }} members</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-slate-600">{{ date('M j, Y', strtotime($communication['sent_date'])) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-16 bg-slate-200 rounded-full h-2">
                                <div class="h-2 rounded-full bg-green-500" style="width: {{ $communication['open_rate'] }}"></div>
                            </div>
                            <span class="text-sm text-slate-600">{{ $communication['open_rate'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $communication['type'] === 'Automated' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $communication['type'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors duration-200" title="Resend">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="text-purple-600 hover:text-purple-800 transition-colors duration-200" title="Duplicate">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-bell text-white text-xl"></i>
            </div>
            <span class="text-blue-100 text-sm">Quick Action</span>
        </div>
        <h3 class="text-xl font-bold mb-2">Send Rehearsal Reminder</h3>
        <p class="text-blue-100 text-sm mb-4">Notify all members about tomorrow's rehearsal</p>
        <button class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
            Send Now
        </button>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-white text-xl"></i>
            </div>
            <span class="text-green-100 text-sm">Quick Action</span>
        </div>
        <h3 class="text-xl font-bold mb-2">Payment Reminders</h3>
        <p class="text-green-100 text-sm mb-4">Send dues reminders to outstanding members</p>
        <button class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
            Send Reminders
        </button>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-white text-xl"></i>
            </div>
            <span class="text-purple-100 text-sm">Quick Action</span>
        </div>
        <h3 class="text-xl font-bold mb-2">Member Newsletter</h3>
        <p class="text-purple-100 text-sm mb-4">Send monthly newsletter to all active members</p>
        <button class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
            Compose Newsletter
        </button>
    </div>
</div>
@endsection