<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Harmony Voices Choir')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .choir-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .admin-sidebar { background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); }
    </style>
</head>
<body class="bg-slate-100">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 admin-sidebar text-white min-h-screen fixed left-0 top-0 z-40">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 choir-gradient rounded-lg flex items-center justify-center">
                        <i class="fas fa-music text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold">Choir Admin</h2>
                        <p class="text-sm text-slate-300">Management System</p>
                    </div>
                </div>

                <!-- User Info -->
                @if(session('admin_user'))
                <div class="bg-slate-700/50 rounded-lg p-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-blue-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold">{{ substr(session('admin_user')['name'], 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-white font-medium">{{ session('admin_user')['name'] }}</p>
                            <p class="text-slate-300 text-sm">{{ session('admin_user')['role'] }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Navigation -->
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-white bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg hover:from-purple-700 hover:to-blue-700 transition-all duration-200">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Members -->
                    <a href="{{ route('admin.members') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-users w-5"></i>
                        <span>Members</span>
                    </a>

                    <!-- Attendance -->
                    <a href="{{ route('admin.attendance') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Attendance</span>
                    </a>

                    <!-- Music Library -->
                    <a href="{{ route('admin.music') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-music w-5"></i>
                        <span>Music Library</span>
                    </a>

                    <!-- Finances -->
                    <a href="{{ route('admin.finances') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-dollar-sign w-5"></i>
                        <span>Finances</span>
                    </a>

                    <!-- Reports -->
                    <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Reports</span>
                    </a>

                    <!-- Communications -->
                    <a href="{{ route('admin.communications') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-envelope w-5"></i>
                        <span>Communications</span>
                    </a>

                    <!-- Settings -->
                    <a href="{{ route('admin.settings') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog w-5"></i>
                        <span>Settings</span>
                    </a>

                    <!-- Placeholder Navigation Items -->
                    <div class="pt-4 border-t border-slate-700">
                        <p class="text-slate-400 text-xs uppercase tracking-wider mb-3 px-4">Additional Features</p>
                        
                        <a href="#" onclick="alert('Rehearsal management coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-calendar-alt w-5"></i>
                            <span>Rehearsals</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Awards tracking coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-trophy w-5"></i>
                            <span>Awards</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Board positions coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-user-tie w-5"></i>
                            <span>Board Positions</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('System maintenance coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-tools w-5"></i>
                            <span>Maintenance</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Back to Website Button -->
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <a href="/" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Website</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-slate-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">@yield('page-title', 'Admin Dashboard')</h1>
                        <p class="text-slate-600">@yield('page-description', 'Manage your choir administration')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative">
                            <button class="text-slate-600 hover:text-slate-800 relative">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                            </button>
                        </div>
                        
                        <!-- Logout -->
                        <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Initialize tooltips and interactive elements
        $(document).ready(function() {
            // Add active state to current page navigation
            const currentPath = window.location.pathname;
            $('aside nav a').each(function() {
                if ($(this).attr('href') === currentPath) {
                    $(this).removeClass('text-slate-300 hover:text-white hover:bg-slate-700')
                           .addClass('text-white bg-gradient-to-r from-purple-600 to-blue-600');
                }
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        });
    </script>
</body>
</html>