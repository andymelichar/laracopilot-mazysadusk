@extends('layouts.admin')

@section('title', 'Music Library - Admin Panel')
@section('page-title', 'Music Library')
@section('page-description', 'Manage digital music collection and voice part assignments')

@section('content')
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Pieces</p>
                <p class="text-3xl font-bold text-slate-800">{{ $musicData['total_pieces'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-music text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Current Term</p>
                <p class="text-3xl font-bold text-slate-800">{{ $musicData['current_term_pieces'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Active Assignments</p>
                <p class="text-3xl font-bold text-slate-800">{{ $musicData['active_assignments'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-tasks text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Pending Uploads</p>
                <p class="text-3xl font-bold text-slate-800">{{ $musicData['pending_uploads'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-upload text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <!-- Header with Actions -->
    <div class="p-6 border-b border-slate-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <h2 class="text-xl font-semibold text-slate-800">Music Collection</h2>
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                <button class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Add Music
                </button>
                <button class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-upload mr-2"></i>Bulk Upload
                </button>
                <button class="bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-download mr-2"></i>Export Catalog
                </button>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="p-6 border-b border-slate-100 bg-slate-50">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Search Music</label>
                <div class="relative">
                    <input type="text" placeholder="Search by title or composer..." class="w-full px-4 py-2 pl-10 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                </div>
            </div>

            <!-- Term Filter -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Term</label>
                <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @foreach($musicData['terms'] as $term)
                    <option value="{{ strtolower($term) }}">{{ $term }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Genre Filter -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Genre</label>
                <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @foreach($musicData['genres'] as $genre)
                    <option value="{{ strtolower($genre) }}">{{ $genre }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Difficulty Filter -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Difficulty</label>
                <select class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @foreach($musicData['difficulties'] as $difficulty)
                    <option value="{{ strtolower($difficulty) }}">{{ $difficulty }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Music Library Grid -->
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($musicData['music_library'] as $piece)
            <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl border border-slate-200 hover:shadow-lg transition-all duration-300">
                <!-- Header -->
                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-800 mb-1">{{ $piece['title'] }}</h3>
                            <p class="text-slate-600">{{ $piece['composer'] }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $piece['status'] === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $piece['status'] }}
                        </span>
                    </div>
                    
                    <!-- Metadata -->
                    <div class="flex items-center space-x-4 text-sm text-slate-500">
                        <span class="flex items-center">
                            <i class="fas fa-tag mr-1"></i>{{ $piece['genre'] }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-signal mr-1"></i>{{ $piece['difficulty'] }}
                        </span>
                    </div>
                </div>

                <!-- Voice Parts -->
                <div class="p-6 border-b border-slate-100">
                    <h4 class="text-sm font-semibold text-slate-700 mb-3">Voice Parts</h4>
                    <div class="grid grid-cols-2 gap-2">
                        @php
                            $voiceColors = [
                                'Soprano' => 'bg-pink-100 text-pink-700',
                                'Alto' => 'bg-purple-100 text-purple-700',
                                'Tenor' => 'bg-blue-100 text-blue-700',
                                'Bass' => 'bg-green-100 text-green-700'
                            ];
                        @endphp
                        @foreach($piece['voice_parts'] as $part)
                        <span class="px-2 py-1 rounded text-xs font-medium text-center {{ $voiceColors[$part] }}">
                            {{ $part }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <!-- Files -->
                <div class="p-6 border-b border-slate-100">
                    <h4 class="text-sm font-semibold text-slate-700 mb-3">Available Files</h4>
                    <div class="space-y-2">
                        @foreach($piece['files'] as $file)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">{{ $file }}</span>
                            <button class="text-purple-600 hover:text-purple-800 transition-colors duration-200">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Actions -->
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-slate-500">
                            ID: {{ $piece['id'] }} • {{ $piece['term'] }}
                        </div>
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors duration-200" title="Assign">
                                <i class="fas fa-user-plus"></i>
                            </button>
                            <button class="text-purple-600 hover:text-purple-800 transition-colors duration-200" title="Upload Files">
                                <i class="fas fa-upload"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-800 transition-colors duration-200" title="Archive">
                                <i class="fas fa-archive"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-slate-100">
        <div class="flex items-center justify-between">
            <div class="text-sm text-slate-600">
                Showing {{ count($musicData['music_library']) }} of {{ $musicData['total_pieces'] }} pieces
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