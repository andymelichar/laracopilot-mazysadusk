<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $choirInfo = [
            'name' => 'Harmony Voices Choir',
            'established' => '2010',
            'members' => 85,
            'performances' => 12,
            'mission' => 'Creating beautiful music and building community through the power of choral singing',
            'next_performance' => [
                'title' => 'Spring Concert: Songs of Hope',
                'date' => '2024-04-15',
                'venue' => 'Community Arts Center',
                'time' => '7:30 PM'
            ],
            'rehearsal_schedule' => [
                'regular' => 'Tuesdays & Thursdays, 7:00-9:00 PM',
                'location' => 'Music Hall, Room 201',
                'sectionals' => 'Saturdays, 10:00 AM-12:00 PM'
            ],
            'voice_parts' => [
                'Soprano' => 22,
                'Alto' => 24,
                'Tenor' => 18,
                'Bass' => 21
            ],
            'recent_achievements' => [
                'First Place - Regional Choir Festival 2023',
                'Outstanding Community Service Award',
                'Featured Performance at State Music Conference'
            ]
        ];

        return view('welcome', compact('choirInfo'));
    }
}