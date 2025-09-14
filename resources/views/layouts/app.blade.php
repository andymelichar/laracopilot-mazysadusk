<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Harmony Voices Choir - Building Community Through Music')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .choir-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .music-note-bg { background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e5e7eb' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 music-note-bg">

    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-md shadow-lg border-b border-purple-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 choir-gradient rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-music text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                            Harmony Voices
                        </h1>
                        <p class="text-sm text-slate-500">Building Community Through Music</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-slate-700 hover:text-purple-600 font-medium transition-colors duration-300">Home</a>
                    <a href="#about" class="text-slate-700 hover:text-purple-600 font-medium transition-colors duration-300">About</a>
                    <a href="#join" class="text-slate-700 hover:text-purple-600 font-medium transition-colors duration-300">Join Us</a>
                    <a href="#performances" class="text-slate-700 hover:text-purple-600 font-medium transition-colors duration-300">Performances</a>
                    <a href="#contact" class="text-slate-700 hover:text-purple-600 font-medium transition-colors duration-300">Contact</a>
                    
                    <!-- Member & Admin Portals -->
                    <div class="flex items-center space-x-3 ml-6 pl-6 border-l border-slate-200">
                        <a href="{{ route('member.login') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                            Member Portal
                        </a>
                        <a href="{{ route('admin.login') }}" class="bg-gradient-to-r from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                            Admin
                        </a>
                    </div>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-slate-600 hover:text-purple-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden py-4 border-t border-slate-200">
                <div class="flex flex-col space-y-4">
                    <a href="/" class="text-slate-700 hover:text-purple-600 font-medium py-2">Home</a>
                    <a href="#about" class="text-slate-700 hover:text-purple-600 font-medium py-2">About</a>
                    <a href="#join" class="text-slate-700 hover:text-purple-600 font-medium py-2">Join Us</a>
                    <a href="#performances" class="text-slate-700 hover:text-purple-600 font-medium py-2">Performances</a>
                    <a href="#contact" class="text-slate-700 hover:text-purple-600 font-medium py-2">Contact</a>
                    <div class="pt-4 border-t border-slate-200">
                        <a href="{{ route('member.login') }}" class="block bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg font-semibold text-center mb-2">
                            Member Portal
                        </a>
                        <a href="{{ route('admin.login') }}" class="block bg-gradient-to-r from-slate-600 to-slate-700 text-white px-4 py-2 rounded-lg font-semibold text-center">
                            Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Four Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Choir Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 choir-gradient rounded-lg flex items-center justify-center">
                            <i class="fas fa-music text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold">Harmony Voices</h3>
                    </div>
                    <p class="text-slate-300 text-sm mb-4 leading-relaxed">
                        Building community through the transformative power of choral music since 2010. Join our musical family!
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#about" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">About Us</a></li>
                        <li><a href="#join" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Join Our Choir</a></li>
                        <li><a href="#performances" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Upcoming Performances</a></li>
                        <li><a href="{{ route('member.login') }}" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Member Portal</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Music Library</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Rehearsal Schedule</a></li>
                    </ul>
                </div>

                <!-- Column 3: Voice Parts -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Voice Parts</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center justify-between">
                            <span class="text-slate-300 text-sm">Soprano</span>
                            <span class="text-purple-400 text-sm font-medium">22 members</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span class="text-slate-300 text-sm">Alto</span>
                            <span class="text-blue-400 text-sm font-medium">24 members</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span class="text-slate-300 text-sm">Tenor</span>
                            <span class="text-green-400 text-sm font-medium">18 members</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span class="text-slate-300 text-sm">Bass</span>
                            <span class="text-orange-400 text-sm font-medium">21 members</span>
                        </li>
                    </ul>
                    <div class="mt-4 p-3 bg-slate-800 rounded-lg">
                        <p class="text-slate-300 text-sm">
                            <i class="fas fa-calendar-alt mr-2 text-purple-400"></i>
                            Rehearsals: Tue & Thu, 7-9 PM
                        </p>
                    </div>
                </div>

                <!-- Column 4: Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-slate-400 mt-0.5"></i>
                            <div>
                                <p class="text-slate-300 text-sm">Community Arts Center</p>
                                <p class="text-slate-300 text-sm">123 Harmony Lane, Music City</p>
                                <p class="text-slate-300 text-sm">Suite 201, MC 12345</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-slate-400"></i>
                            <p class="text-slate-300 text-sm">(555) 123-SING</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-slate-400"></i>
                            <p class="text-slate-300 text-sm">info@harmonyvoices.org</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-globe text-slate-400"></i>
                            <p class="text-slate-300 text-sm">www.harmonyvoices.org</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Border and Copyright -->
            <div class="border-t border-slate-700 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <!-- Left: Copyright -->
                    <div class="text-sm text-slate-400 mb-4 md:mb-0">
                        © {{ date('Y') }} Harmony Voices Choir. All rights reserved.
                    </div>
                    
                    <!-- Center: Privacy Links -->
                    <div class="flex space-x-6 mb-4 md:mb-0">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Privacy Policy</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Terms of Service</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Code of Conduct</a>
                    </div>
                    
                    <!-- Right: LaraCopilot Branding -->
                    <div class="text-sm text-slate-400">
                        Made with ❤️ <span class="text-white font-medium">LaraCopilot</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        $('#mobile-menu-button').click(function() {
            $('#mobile-menu').toggleClass('hidden');
        });

        // Smooth scrolling for anchor links
        $('a[href^="#"]').click(function(e) {
            e.preventDefault();
            const target = $($(this).attr('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });

        // Header background on scroll
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('header').addClass('bg-white/98');
            } else {
                $('header').removeClass('bg-white/98');
            }
        });
    </script>
</body>
</html>