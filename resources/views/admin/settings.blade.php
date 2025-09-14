@extends('layouts.admin')

@section('title', 'Settings - Admin Panel')
@section('page-title', 'System Settings')
@section('page-description', 'Configure choir organization and system preferences')

@section('content')
<!-- Settings Navigation Tabs -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 mb-8">
    <div class="border-b border-slate-200">
        <nav class="flex space-x-8 px-6" aria-label="Tabs">
            <button class="settings-tab active border-b-2 border-purple-500 py-4 px-1 text-sm font-medium text-purple-600" data-tab="organization">
                <i class="fas fa-building mr-2"></i>Organization
            </button>
            <button class="settings-tab border-b-2 border-transparent py-4 px-1 text-sm font-medium text-slate-500 hover:text-slate-700" data-tab="system">
                <i class="fas fa-cogs mr-2"></i>System
            </button>
            <button class="settings-tab border-b-2 border-transparent py-4 px-1 text-sm font-medium text-slate-500 hover:text-slate-700" data-tab="notifications">
                <i class="fas fa-bell mr-2"></i>Notifications
            </button>
            <button class="settings-tab border-b-2 border-transparent py-4 px-1 text-sm font-medium text-slate-500 hover:text-slate-700" data-tab="financial">
                <i class="fas fa-dollar-sign mr-2"></i>Financial
            </button>
            <button class="settings-tab border-b-2 border-transparent py-4 px-1 text-sm font-medium text-slate-500 hover:text-slate-700" data-tab="users">
                <i class="fas fa-users-cog mr-2"></i>Admin Users
            </button>
        </nav>
    </div>

    <!-- Organization Settings -->
    <div id="organization-tab" class="tab-content p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Organization Information</h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Organization Name</label>
                    <input type="text" value="{{ $settingsData['organization']['name'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Founded Year</label>
                    <input type="number" value="{{ $settingsData['organization']['founded'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Music Director</label>
                    <input type="text" value="{{ $settingsData['organization']['director'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Primary Location</label>
                    <input type="text" value="{{ $settingsData['organization']['location'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Website</label>
                    <input type="url" value="{{ $settingsData['organization']['website'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Email</label>
                    <input type="email" value="{{ $settingsData['organization']['email'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Phone</label>
                    <input type="tel" value="{{ $settingsData['organization']['phone'] }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Organization Logo</label>
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-music text-white text-xl"></i>
                        </div>
                        <div>
                            <button class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                                Upload New Logo
                            </button>
                            <p class="text-sm text-slate-500 mt-1">PNG, JPG up to 2MB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Settings -->
    <div id="system-tab" class="tab-content p-6 hidden">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">System Configuration</h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Timezone</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="America/New_York" {{ $settingsData['system_settings']['timezone'] === 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                        <option value="America/Chicago">Central Time</option>
                        <option value="America/Denver">Mountain Time</option>
                        <option value="America/Los_Angeles">Pacific Time</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Date Format</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="MM/DD/YYYY" {{ $settingsData['system_settings']['date_format'] === 'MM/DD/YYYY' ? 'selected' : '' }}>MM/DD/YYYY</option>
                        <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                        <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Currency</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="USD" {{ $settingsData['system_settings']['currency'] === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="GBP">GBP (£)</option>
                        <option value="CAD">CAD ($)</option>
                    </select>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">System Language</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="English" {{ $settingsData['system_settings']['language'] === 'English' ? 'selected' : '' }}>English</option>
                        <option value="Spanish">Spanish</option>
                        <option value="French">French</option>
                        <option value="German">German</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Backup Frequency</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="Daily" {{ $settingsData['system_settings']['backup_frequency'] === 'Daily' ? 'selected' : '' }}>Daily</option>
                        <option value="Weekly">Weekly</option>
                        <option value="Monthly">Monthly</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Session Timeout</label>
                    <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="15 minutes">15 minutes</option>
                        <option value="30 minutes" {{ $settingsData['system_settings']['session_timeout'] === '30 minutes' ? 'selected' : '' }}>30 minutes</option>
                        <option value="1 hour">1 hour</option>
                        <option value="2 hours">2 hours</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Settings -->
    <div id="notifications-tab" class="tab-content p-6 hidden">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Notification Preferences</h3>
        <div class="space-y-6">
            @foreach($settingsData['notification_preferences'] as $setting => $enabled)
            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                <div>
                    <h4 class="font-medium text-slate-800 capitalize">{{ str_replace('_', ' ', $setting) }}</h4>
                    <p class="text-sm text-slate-600">
                        @switch($setting)
                            @case('email_notifications')
                                Enable email notifications for system events
                                @break
                            @case('sms_notifications')
                                Send SMS notifications for urgent matters
                                @break
                            @case('push_notifications')
                                Browser push notifications for real-time updates
                                @break
                            @case('reminder_frequency')
                                How often to send rehearsal reminders ({{ $enabled }})
                                @break
                            @case('absence_deadline')
                                Deadline for absence submissions ({{ $enabled }})
                                @break
                        @endswitch
                    </p>
                </div>
                <div class="flex items-center">
                    @if(in_array($setting, ['reminder_frequency', 'absence_deadline']))
                        <select class="px-3 py-1 border border-slate-300 rounded text-sm">
                            @if($setting === 'reminder_frequency')
                                <option value="24 hours" {{ $enabled === '24 hours' ? 'selected' : '' }}>24 hours</option>
                                <option value="48 hours">48 hours</option>
                                <option value="1 week">1 week</option>
                            @else
                                <option value="2 hours" {{ $enabled === '2 hours' ? 'selected' : '' }}>2 hours</option>
                                <option value="4 hours">4 hours</option>
                                <option value="24 hours">24 hours</option>
                            @endif
                        </select>
                    @else
                        <input type="checkbox" {{ $enabled ? 'checked' : '' }} class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Financial Settings -->
    <div id="financial-tab" class="tab-content p-6 hidden">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Financial Configuration</h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Monthly Dues Amount</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-500">$</span>
                        <input type="number" value="{{ $settingsData['financial_settings']['monthly_dues'] }}" step="0.01" class="w-full pl-8 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Late Fee Amount</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-500">$</span>
                        <input type="number" value="{{ $settingsData['financial_settings']['late_fee'] }}" step="0.01" class="w-full pl-8 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Payment Methods</label>
                    <div class="space-y-2">
                        @foreach($settingsData['financial_settings']['payment_methods'] as $method)
                        <label class="flex items-center">
                            <input type="checkbox" checked class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-slate-700">{{ $method }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Payment Plans</label>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" {{ $settingsData['financial_settings']['payment_plans'] ? 'checked' : '' }} class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                        <span class="text-sm text-slate-700">Allow payment plans for members</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Scholarship Program</label>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" {{ $settingsData['financial_settings']['scholarship_program'] ? 'checked' : '' }} class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                        <span class="text-sm text-slate-700">Enable scholarship and waiver programs</span>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-medium text-blue-800 mb-2">Payment Processing</h4>
                    <p class="text-sm text-blue-600 mb-3">Configure online payment processing settings and merchant accounts.</p>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors duration-200">
                        Configure Payment Gateway
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Users -->
    <div id="users-tab" class="tab-content p-6 hidden">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-800">Admin Users</h3>
            <button class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i>Add Admin User
            </button>
        </div>
        
        <div class="space-y-4">
            @foreach($settingsData['admin_users'] as $user)
            <div class="bg-slate-50 rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-blue-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold">{{ substr($user['name'], 0, 1) }}</span>
                        </div>
                        <div>
                            <h4 class="font-medium text-slate-800">{{ $user['name'] }}</h4>
                            <p class="text-sm text-slate-600">{{ $user['email'] }}</p>
                            <div class="flex items-center space-x-4 mt-1">
                                <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full">{{ $user['role'] }}</span>
                                <span class="text-xs text-slate-500">Last login: {{ $user['last_login'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="text-green-600 hover:text-green-800 transition-colors duration-200" title="Permissions">
                            <i class="fas fa-key"></i>
                        </button>
                        @if($user['role'] !== 'Super Admin')
                        <button class="text-red-600 hover:text-red-800 transition-colors duration-200" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Save Settings Button -->
<div class="flex justify-end">
    <button class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
        <i class="fas fa-save mr-2"></i>Save All Settings
    </button>
</div>

<script>
// Tab switching functionality
$('.settings-tab').click(function() {
    const tabId = $(this).data('tab');
    
    // Update tab appearance
    $('.settings-tab').removeClass('active border-purple-500 text-purple-600').addClass('border-transparent text-slate-500');
    $(this).addClass('active border-purple-500 text-purple-600').removeClass('border-transparent text-slate-500');
    
    // Show/hide tab content
    $('.tab-content').addClass('hidden');
    $(`#${tabId}-tab`).removeClass('hidden');
});
</script>
@endsection