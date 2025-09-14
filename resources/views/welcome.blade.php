@extends('layouts.app')

@section('title', 'Harmony Voices Choir - Building Community Through Music')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-4 h-4 bg-purple-300 rounded-full opacity-70 animate-pulse"></div>
        <div class="absolute top-40 right-20 w-6 h-6 bg-blue-300 rounded-full opacity-50 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-40 left-20 w-8 h-8 bg-indigo-300 rounded-full opacity-60 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-20 right-40 w-5 h-5 bg-purple-400 rounded-full opacity-80 animate-pulse" style="animation-delay: 0.5s;"></div>
    </div>
    
    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <div class="mb-8">
            <div class="w-24 h-24 choir-gradient rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-music text-white text-3xl"></i>
            </div>
        </div>
        
        <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-purple-100 to-blue-200">
            {{ $choirInfo['name'] }}
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-purple-100 max-w-3xl mx-auto leading-relaxed">
            {{ $choirInfo['mission'] }}
        </p>
        
        <!-- Performance Stats -->
        <div class="flex flex-wrap justify-center gap-8 mb-12">
            <div class="text-center">
                <div class="text-3xl font-bold text-white">{{ $choirInfo['members'] }}</div>
                <div class="text-purple-200 text-sm">Active Members</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-white">{{ $choirInfo['performances'] }}</div>
                <div class="text-purple-200 text-sm">Annual Performances</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-white">{{ date('Y') - $choirInfo['established'] }}</div>
                <div class="text-purple-200 text-sm">Years of Music</div>
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#join" class="bg-gradient-to-r from-purple-500 to-blue-600 hover:from-purple-600 hover:to-blue-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-microphone mr-2"></i>Join Our Choir
            </a>
            <a href="#performances" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-calendar-alt mr-2"></i>Upcoming Events
            </a>
        </div>
    </div>
</section>

<!-- Next Performance Banner -->
<section class="py-12 bg-gradient-to-r from-purple-600 to-blue-600">
    <div class="max-w-7xl mx-auto px-4 text-center text-white">
        <div class="flex items-center justify-center mb-4">
            <i class="fas fa-star text-yellow-300 text-2xl mr-3"></i>
            <h2 class="text-2xl md:text-3xl font-bold">Next Performance</h2>
            <i class="fas fa-star text-yellow-300 text-2xl ml-3"></i>
        </div>
        <h3 class="text-3xl md:text-4xl font-bold mb-2">{{ $choirInfo['next_performance']['title'] }}</h3>
        <div class="flex flex-col md:flex-row items-center justify-center space-y-2 md:space-y-0 md:space-x-8 text-lg">
            <div class="flex items-center">
                <i class="fas fa-calendar mr-2"></i>
                {{ date('F j, Y', strtotime($choirInfo['next_performance']['date'])) }}
            </div>
            <div class="flex items-center">
                <i class="fas fa-clock mr-2"></i>
                {{ $choirInfo['next_performance']['time'] }}
            </div>
            <div class="flex items-center">
                <i class="fas fa-map-marker-alt mr-2"></i>
                {{ $choirInfo['next_performance']['venue'] }}
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-gradient-to-br from-slate-50 to-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6">About Our Choir</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                Since {{ $choirInfo['established'] }}, we've been bringing people together through the joy of choral music, 
                creating lasting friendships and unforgettable musical experiences.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div class="space-y-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-purple-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-blue-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-heart text-white text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800">Our Mission</h3>
                    </div>
                    <p class="text-slate-600 leading-relaxed">
                        {{ $choirInfo['mission'] }}. We welcome singers of all skill levels and backgrounds to join our musical family.
                    </p>
                </div>

                <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-blue-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-trophy text-white text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800">Recent Achievements</h3>
                    </div>
                    <ul class="space-y-2">
                        @foreach($choirInfo['recent_achievements'] as $achievement)
                        <li class="flex items-center text-slate-600">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            {{ $achievement }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Voice Parts Distribution -->
            <div class="bg-white/90 backdrop-blur-md rounded-3xl p-8 shadow-2xl border border-slate-200">
                <h3 class="text-2xl font-bold text-slate-800 mb-6 text-center">Our Voice Parts</h3>
                <div class="space-y-4">
                    @php
                        $voiceColors = [
                            'Soprano' => 'from-pink-400 to-purple-500',
                            'Alto' => 'from-purple-400 to-blue-500',
                            'Tenor' => 'from-blue-400 to-green-500',
                            'Bass' => 'from-green-400 to-teal-500'
                        ];
                    @endphp
                    
                    @foreach($choirInfo['voice_parts'] as $part => $count)
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r {{ $voiceColors[$part] }} rounded-xl text-white">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <span class="font-semibold text-lg">{{ $part }}</span>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold">{{ $count }}</div>
                            <div class="text-sm opacity-90">members</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-6 p-4 bg-slate-100 rounded-xl text-center">
                    <p class="text-slate-600 font-medium">Total Active Members: {{ array_sum($choirInfo['voice_parts']) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Join Section -->
<section id="join" class="py-20 bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Join Our Musical Family</h2>
            <p class="text-xl text-purple-100 max-w-3xl mx-auto leading-relaxed">
                Whether you're a seasoned singer or just starting your musical journey, there's a place for you in our choir.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Rehearsal Schedule -->
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-500 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-calendar-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Rehearsal Schedule</h3>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-purple-300 mr-3"></i>
                        <span>{{ $choirInfo['rehearsal_schedule']['regular'] }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-purple-300 mr-3"></i>
                        <span>{{ $choirInfo['rehearsal_schedule']['location'] }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-users text-purple-300 mr-3"></i>
                        <span>{{ $choirInfo['rehearsal_schedule']['sectionals'] }}</span>
                    </div>
                </div>
            </div>

            <!-- What We Offer -->
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-gift text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">What We Offer</h3>
                <ul class="space-y-3">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-3"></i>
                        <span>Professional music instruction</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-3"></i>
                        <span>Performance opportunities</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-3"></i>
                        <span>Welcoming community</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-3"></i>
                        <span>Music library access</span>
                    </li>
                </ul>
            </div>

            <!-- Get Started -->
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-teal-500 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-microphone text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Getting Started</h3>
                <div class="space-y-4">
                    <p class="text-purple-100">Ready to join us? Contact our director to schedule an audition or attend a rehearsal as our guest.</p>
                    <button class="w-full bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        Contact Us Today
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Performances Section -->
<section id="performances" class="py-20 bg-gradient-to-br from-slate-50 to-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6">Upcoming Performances</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                Join us for these upcoming musical experiences that celebrate the power of community and song.
            </p>
        </div>

        <!-- Featured Performance -->
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-3xl p-8 md:p-12 text-white mb-12 shadow-2xl">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-2/3 mb-6 lg:mb-0">
                    <div class="flex items-center mb-4">
                        <span class="bg-yellow-400 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold mr-3">Featured Event</span>
                        <i class="fas fa-star text-yellow-300"></i>
                    </div>
                    <h3 class="text-3xl md:text-4xl font-bold mb-4">{{ $choirInfo['next_performance']['title'] }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-lg">
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-3 text-purple-200"></i>
                            {{ date('M j, Y', strtotime($choirInfo['next_performance']['date'])) }}
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-3 text-purple-200"></i>
                            {{ $choirInfo['next_performance']['time'] }}
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-purple-200"></i>
                            {{ $choirInfo['next_performance']['venue'] }}
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/3 text-center lg:text-right">
                    <button class="bg-white text-purple-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-purple-50 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Get Tickets
                    </button>
                </div>
            </div>
        </div>

        <!-- Performance History -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-music text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-slate-800 mb-2">Classical Masterworks</h4>
                <p class="text-slate-600 mb-4">Experience timeless compositions from the great masters of choral music.</p>
                <div class="text-sm text-purple-600 font-medium">Previous Performance</div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-heart text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-slate-800 mb-2">Holiday Concert</h4>
                <p class="text-slate-600 mb-4">Celebrate the season with beloved holiday songs and festive cheer.</p>
                <div class="text-sm text-blue-600 font-medium">Annual Tradition</div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-globe text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-slate-800 mb-2">World Music Festival</h4>
                <p class="text-slate-600 mb-4">Explore diverse musical traditions from around the globe.</p>
                <div class="text-sm text-green-600 font-medium">Coming This Fall</div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-gradient-to-br from-slate-800 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Get In Touch</h2>
            <p class="text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                Ready to join our musical family or have questions about our choir? We'd love to hear from you!
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="space-y-8">
                <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 choir-gradient rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold">Visit Us</h3>
                    </div>
                    <p class="text-slate-300">{{ $choirInfo['rehearsal_schedule']['location'] }}</p>
                    <p class="text-slate-300">123 Harmony Lane, Music City, MC 12345</p>
                </div>

                <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 choir-gradient rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold">Call Us</h3>
                    </div>
                    <p class="text-slate-300">(555) 123-SING</p>
                    <p class="text-slate-400 text-sm">Monday - Friday, 9 AM - 5 PM</p>
                </div>

                <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 choir-gradient rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold">Email Us</h3>
                    </div>
                    <p class="text-slate-300">info@harmonyvoices.org</p>
                    <p class="text-slate-400 text-sm">We typically respond within 24 hours</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-8 border border-white/10">
                <h3 class="text-2xl font-bold mb-6">Send Us a Message</h3>
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">First Name</label>
                            <input type="text" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Your first name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Last Name</label>
                            <input type="text" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Your last name">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                        <input type="email" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="your@email.com">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Voice Part (if known)</label>
                        <select class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select your voice part</option>
                            <option value="soprano">Soprano</option>
                            <option value="alto">Alto</option>
                            <option value="tenor">Tenor</option>
                            <option value="bass">Bass</option>
                            <option value="unsure">Not sure</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Message</label>
                        <textarea rows="4" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Tell us about your interest in joining our choir..."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-blue-600 hover:from-purple-600 hover:to-blue-700 text-white px-6 py-4 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-paper-plane mr-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection