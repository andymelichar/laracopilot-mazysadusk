<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    private $memberUsers = [
        [
            'id' => 'M001',
            'name' => 'Sarah Johnson',
            'email' => 'sarah.j@email.com',
            'voice_part' => 'Soprano',
            'magic_code' => 'SJ2024SPRING',
            'dues_balance' => 0.00,
            'attendance_rate' => 95.2
        ],
        [
            'id' => 'M002',
            'name' => 'Michael Brown',
            'email' => 'mike.brown@email.com',
            'voice_part' => 'Bass',
            'magic_code' => 'MB2024SPRING',
            'dues_balance' => 150.00,
            'attendance_rate' => 88.7
        ]
    ];

    public function showLogin()
    {
        if (session('member_logged_in')) {
            return redirect()->route('member.dashboard');
        }
        
        return view('member.login', ['memberUsers' => $this->memberUsers]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $magicCode = $request->input('magic_code');

        foreach ($this->memberUsers as $user) {
            if ($user['email'] === $email && $user['magic_code'] === $magicCode) {
                session([
                    'member_logged_in' => true,
                    'member_user' => $user
                ]);
                return redirect()->route('member.dashboard');
            }
        }

        return back()->with('error', 'Invalid credentials or magic code');
    }

    public function dashboard()
    {
        if (!session('member_logged_in')) {
            return redirect()->route('member.login');
        }

        $memberData = [
            'upcoming_rehearsals' => [
                ['date' => '2024-03-19', 'type' => 'Regular Rehearsal', 'time' => '7:00-9:00 PM'],
                ['date' => '2024-03-21', 'type' => 'Sectional', 'time' => '10:00 AM-12:00 PM'],
                ['date' => '2024-03-26', 'type' => 'Dress Rehearsal', 'time' => '6:00-9:00 PM']
            ],
            'recent_attendance' => [
                ['date' => '2024-03-14', 'status' => 'Present', 'type' => 'Regular Rehearsal'],
                ['date' => '2024-03-12', 'status' => 'Present', 'type' => 'Regular Rehearsal'],
                ['date' => '2024-03-09', 'status' => 'Late', 'type' => 'Sectional']
            ],
            'current_music' => [
                ['title' => 'Ave Maria', 'composer' => 'Schubert', 'status' => 'Learning'],
                ['title' => 'Bridge Over Troubled Water', 'composer' => 'Simon', 'status' => 'Review'],
                ['title' => 'Amazing Grace', 'composer' => 'Traditional', 'status' => 'Performance Ready']
            ]
        ];

        return view('member.dashboard', compact('memberData'));
    }

    public function music()
    {
        if (!session('member_logged_in')) {
            return redirect()->route('member.login');
        }

        $musicData = [
            'current_pieces' => [
                [
                    'title' => 'Ave Maria',
                    'composer' => 'Franz Schubert',
                    'voice_part' => 'Soprano',
                    'files' => [
                        'Sheet Music (PDF)' => 'ave-maria-soprano.pdf',
                        'Learning Track (MP3)' => 'ave-maria-soprano-track.mp3',
                        'Reference Recording' => 'ave-maria-full.mp3'
                    ],
                    'status' => 'Current'
                ]
            ]
        ];

        return view('member.music', compact('musicData'));
    }

    public function attendance()
    {
        if (!session('member_logged_in')) {
            return redirect()->route('member.login');
        }

        return view('member.attendance');
    }

    public function profile()
    {
        if (!session('member_logged_in')) {
            return redirect()->route('member.login');
        }

        return view('member.profile');
    }

    public function payments()
    {
        if (!session('member_logged_in')) {
            return redirect()->route('member.login');
        }

        return view('member.payments');
    }

    public function logout()
    {
        session()->forget(['member_logged_in', 'member_user']);
        return redirect()->route('member.login');
    }
}