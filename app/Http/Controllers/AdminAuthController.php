<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminUsers = [
        [
            'email' => 'director@harmonychoir.com',
            'password' => 'director123',
            'name' => 'Sarah Mitchell',
            'role' => 'Music Director',
            'permissions' => 'Super Admin'
        ],
        [
            'email' => 'admin@harmonychoir.com',
            'password' => 'admin123',
            'name' => 'Michael Chen',
            'role' => 'Administrative Manager',
            'permissions' => 'Full Admin'
        ],
        [
            'email' => 'music@harmonychoir.com',
            'password' => 'music123',
            'name' => 'Emily Rodriguez',
            'role' => 'Music Librarian',
            'permissions' => 'Music Admin'
        ]
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login', ['adminUsers' => $this->adminUsers]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminUsers as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}