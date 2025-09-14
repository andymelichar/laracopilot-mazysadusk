@extends('layouts.app')

@section('title', 'Music Library - Member Portal')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50 p-8 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800 mb-2">Music Library</h1>
                    <p class="text-slate-600">Access your sheet music, learning tracks, and reference recordings</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('member.dashboard') }}" class="bg-gradient-to-r from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Voice Part Filter -->
        <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-lg border border-white/50 p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">Your Voice Part</h2>
                    <p class="text-slate-600">{{ session('member_user')['voice_part'] }} Section</p>
                </div>
                <div class="flex items-center space-x-2">
                    @php
                        $voiceColors = [
                            'Soprano' => 'from-pink-400 to-purple-500',
                            'Alto' => 'from-purple-400 to-blue-500',
                            'Tenor' => 'from-blue-400 to-green-500',
                            'Bass' => 'from-green-400 to-teal-500'
                        ];
                    @endphp
                    <div class="w-10 h-10 bg-gradient-to-r {{ $voiceColors[session('member_user')['voice_part']] }} rounded-lg flex items-center justify-center">
                        <i class="fas fa-music text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Music Pieces -->
        <div class="space-y-8">
            @foreach($musicData['current_pieces'] as $piece)
            <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50 overflow-hidden">
                <!-- Piece Header -->
                <div class="bg-gradient-to-r from-purple-500 to-blue-600 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-2">{{ $piece['title'] }}</h3>
                            <p class="text-purple-100">by {{ $piece['composer'] }}</p>
                        </div>
                        <div class="text-right">
                            <span class="bg-white/20 px-3 py-1 rounded-full text-sm">{{ $piece['voice_part'] }}</span>
                            <div class="mt-2">
                                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $piece['status'] === 'Current' ? 'bg-green-400 text-green-900' : 'bg-yellow-400 text-yellow-900' }}">
                                    {{ $piece['status'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Files Section -->
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-slate-800 mb-6">Available Materials</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($piece['files'] as $fileType => $fileName)
                        <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-6 border border-slate-100 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                                    @if(strpos($fileType, 'PDF') !== false)
                                        <i class="fas fa-file-pdf text-white text-xl"></i>
                                    @elseif(strpos($fileType, 'MP3') !== false)
                                        <i class="fas fa-file-audio text-white text-xl"></i>
                                    @else
                                        <i class="fas fa-file text-white text-xl"></i>
                                    @endif
                                </div>
                                <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-full">
                                    @if(strpos($fileType, 'PDF') !== false)
                                        PDF
                                    @elseif(strpos($fileType, 'MP3') !== false)
                                        MP3
                                    @else
                                        Audio
                                    @endif
                                </span>
                            </div>
                            
                            <h5 class="font-semibold text-slate-800 mb-2">{{ $fileType }}</h5>
                            <p class="text-sm text-slate-600 mb-4">{{ $fileName }}</p>
                            
                            <div class="flex space-x-2">
                                <button class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 text-sm">
                                    <i class="fas fa-download mr-1"></i>Download
                                </button>
                                @if(strpos($fileType, 'MP3') !== false)
                                <button class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 text-sm">
                                    <i class="fas fa-play mr-1"></i>Play
                                </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Practice Notes -->
                    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                        <h5 class="font-semibold text-blue-800 mb-2 flex items-center">
                            <i class="fas fa-lightbulb mr-2"></i>Practice Notes
                        </h5>
                        <p class="text-blue-700 text-sm">
                            Focus on measures 32-48 this week. Pay attention to the dynamic changes and breath marks. 
                            Listen to the learning track for proper phrasing and intonation.
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Practice Tips -->
        <div class="mt-8 bg-white/90 backdrop-blur-md rounded-3xl shadow-xl border border-white/50 p-6">
            <h2 class="text-xl font-semibold text-slate-800 mb-6 flex items-center">
                <i class="fas fa-graduation-cap text-purple-500 mr-3"></i>
                Practice Tips for {{ session('member_user')['voice_part'] }}s
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-headphones text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-800">Use Learning Tracks</h3>
                            <p class="text-slate-600 text-sm">Practice with your part isolated, then with all parts together.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-clock text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-800">Regular Practice</h3>
                            <p class="text-slate-600 text-sm">15-20 minutes daily is more effective than long sessions once a week.</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-volume-up text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-800">Vocal Warm-ups</h3>
                            <p class="text-slate-600 text-sm">Always warm up your voice before practicing difficult passages.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-pencil-alt text-orange-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-800">Mark Your Music</h3>
                            <p class="text-slate-600 text-sm">Don't hesitate to mark breath marks, dynamics, and difficult passages.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection