<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // Check admin authentication for all methods
    }

    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $dashboardData = [
            'stats' => [
                'total_members' => 85,
                'active_members' => 78,
                'upcoming_rehearsals' => 3,
                'pending_payments' => 12,
                'music_pieces' => 24,
                'attendance_rate' => 92.5
            ],
            'recent_activity' => [
                ['action' => 'New member registered', 'member' => 'Jessica Thompson', 'time' => '2 hours ago'],
                ['action' => 'Payment received', 'member' => 'David Wilson', 'time' => '4 hours ago'],
                ['action' => 'Absence reported', 'member' => 'Maria Garcia', 'time' => '1 day ago'],
                ['action' => 'Music uploaded', 'piece' => 'Ave Maria - Schubert', 'time' => '2 days ago']
            ],
            'upcoming_events' => [
                ['type' => 'Regular Rehearsal', 'date' => '2024-03-19', 'time' => '7:00 PM'],
                ['type' => 'Sectional - Soprano/Alto', 'date' => '2024-03-21', 'time' => '10:00 AM'],
                ['type' => 'Dress Rehearsal', 'date' => '2024-03-25', 'time' => '6:00 PM']
            ],
            'voice_distribution' => [
                'Soprano' => 22,
                'Alto' => 24,
                'Tenor' => 18,
                'Bass' => 21
            ]
        ];

        return view('admin.dashboard', compact('dashboardData'));
    }

    public function members()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $membersData = [
            'total_members' => 85,
            'active_members' => 78,
            'inactive_members' => 7,
            'new_this_month' => 3,
            'members' => [
                [
                    'id' => 'M001',
                    'name' => 'Sarah Johnson',
                    'voice_part' => 'Soprano',
                    'email' => 'sarah.j@email.com',
                    'phone' => '(555) 123-4567',
                    'status' => 'Active',
                    'dues_status' => 'Paid',
                    'attendance_rate' => '95%',
                    'joined' => '2023-09-15'
                ],
                [
                    'id' => 'M002',
                    'name' => 'Michael Brown',
                    'voice_part' => 'Bass',
                    'email' => 'mike.brown@email.com',
                    'phone' => '(555) 234-5678',
                    'status' => 'Active',
                    'dues_status' => 'Outstanding',
                    'attendance_rate' => '88%',
                    'joined' => '2022-01-10'
                ],
                [
                    'id' => 'M003',
                    'name' => 'Emily Davis',
                    'voice_part' => 'Alto',
                    'email' => 'emily.davis@email.com',
                    'phone' => '(555) 345-6789',
                    'status' => 'Active',
                    'dues_status' => 'Paid',
                    'attendance_rate' => '92%',
                    'joined' => '2023-03-22'
                ]
            ],
            'voice_parts' => ['All', 'Soprano', 'Alto', 'Tenor', 'Bass'],
            'status_options' => ['All', 'Active', 'Inactive', 'On Leave'],
            'dues_options' => ['All', 'Paid', 'Outstanding', 'Overdue']
        ];

        return view('admin.members', compact('membersData'));
    }

    public function attendance()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $attendanceData = [
            'overall_rate' => 92.5,
            'this_week_rate' => 89.2,
            'last_rehearsal' => [
                'date' => '2024-03-14',
                'type' => 'Regular Rehearsal',
                'present' => 72,
                'absent' => 8,
                'late' => 3,
                'excused' => 2
            ],
            'recent_rehearsals' => [
                [
                    'date' => '2024-03-14',
                    'type' => 'Regular Rehearsal',
                    'attendance_rate' => '89.2%',
                    'present' => 72,
                    'total' => 85
                ],
                [
                    'date' => '2024-03-12',
                    'type' => 'Regular Rehearsal',
                    'attendance_rate' => '94.1%',
                    'present' => 80,
                    'total' => 85
                ],
                [
                    'date' => '2024-03-09',
                    'type' => 'Sectional - All',
                    'attendance_rate' => '87.5%',
                    'present' => 70,
                    'total' => 80
                ]
            ],
            'pending_absences' => [
                [
                    'member' => 'Jessica Thompson',
                    'date' => '2024-03-19',
                    'reason' => 'Work commitment',
                    'status' => 'Pending'
                ],
                [
                    'member' => 'Robert Lee',
                    'date' => '2024-03-21',
                    'reason' => 'Family event',
                    'status' => 'Pending'
                ]
            ],
            'upcoming_rehearsals' => [
                ['date' => '2024-03-19', 'type' => 'Regular Rehearsal', 'time' => '7:00 PM'],
                ['date' => '2024-03-21', 'type' => 'Sectional', 'time' => '10:00 AM'],
                ['date' => '2024-03-26', 'type' => 'Dress Rehearsal', 'time' => '6:00 PM']
            ]
        ];

        return view('admin.attendance', compact('attendanceData'));
    }

    public function music()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $musicData = [
            'total_pieces' => 24,
            'current_term_pieces' => 8,
            'active_assignments' => 6,
            'pending_uploads' => 3,
            'music_library' => [
                [
                    'id' => 'MUS001',
                    'title' => 'Ave Maria',
                    'composer' => 'Franz Schubert',
                    'genre' => 'Classical',
                    'difficulty' => 'Intermediate',
                    'term' => 'Spring 2024',
                    'voice_parts' => ['Soprano', 'Alto', 'Tenor', 'Bass'],
                    'files' => ['Sheet Music (PDF)', 'Learning Tracks (MP3)', 'Reference Recording'],
                    'status' => 'Active'
                ],
                [
                    'id' => 'MUS002',
                    'title' => 'Bridge Over Troubled Water',
                    'composer' => 'Paul Simon',
                    'genre' => 'Contemporary',
                    'difficulty' => 'Advanced',
                    'term' => 'Spring 2024',
                    'voice_parts' => ['Soprano', 'Alto', 'Tenor', 'Bass'],
                    'files' => ['Sheet Music (PDF)', 'Learning Tracks (MP3)'],
                    'status' => 'Active'
                ],
                [
                    'id' => 'MUS003',
                    'title' => 'Amazing Grace',
                    'composer' => 'Traditional',
                    'genre' => 'Spiritual',
                    'difficulty' => 'Beginner',
                    'term' => 'Spring 2024',
                    'voice_parts' => ['Soprano', 'Alto', 'Tenor', 'Bass'],
                    'files' => ['Sheet Music (PDF)', 'Reference Recording'],
                    'status' => 'Archived'
                ]
            ],
            'terms' => ['All', 'Spring 2024', 'Fall 2023', 'Spring 2023'],
            'genres' => ['All', 'Classical', 'Contemporary', 'Spiritual', 'Folk', 'Jazz'],
            'difficulties' => ['All', 'Beginner', 'Intermediate', 'Advanced']
        ];

        return view('admin.music', compact('musicData'));
    }

    public function finances()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $financesData = [
            'total_revenue' => 12750.00,
            'outstanding_dues' => 2840.00,
            'collected_this_month' => 3200.00,
            'payment_plans_active' => 8,
            'financial_summary' => [
                'monthly_dues' => 10500.00,
                'performance_fees' => 1800.00,
                'late_fees' => 450.00,
                'scholarships_awarded' => -1200.00
            ],
            'recent_payments' => [
                [
                    'member' => 'Sarah Johnson',
                    'amount' => 150.00,
                    'method' => 'Credit Card',
                    'date' => '2024-03-15',
                    'type' => 'Monthly Dues',
                    'status' => 'Completed'
                ],
                [
                    'member' => 'Michael Brown',
                    'amount' => 75.00,
                    'method' => 'Bank Transfer',
                    'date' => '2024-03-14',
                    'type' => 'Payment Plan',
                    'status' => 'Completed'
                ],
                [
                    'member' => 'Emily Davis',
                    'amount' => 150.00,
                    'method' => 'Check',
                    'date' => '2024-03-13',
                    'type' => 'Monthly Dues',
                    'status' => 'Processing'
                ]
            ],
            'outstanding_balances' => [
                ['member' => 'Robert Wilson', 'amount' => 300.00, 'overdue_days' => 15],
                ['member' => 'Lisa Martinez', 'amount' => 225.00, 'overdue_days' => 8],
                ['member' => 'James Taylor', 'amount' => 150.00, 'overdue_days' => 3]
            ],
            'payment_methods' => [
                'Credit/Debit Card' => 65,
                'Bank Transfer' => 20,
                'Cash/Check' => 15
            ]
        ];

        return view('admin.finances', compact('financesData'));
    }

    public function reports()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $reportsData = [
            'available_reports' => [
                'Member Reports' => [
                    'Member Directory',
                    'Attendance Summary',
                    'Voice Part Distribution',
                    'Membership Growth'
                ],
                'Financial Reports' => [
                    'Payment History',
                    'Outstanding Balances',
                    'Revenue Analysis',
                    'Scholarship Report'
                ],
                'Attendance Reports' => [
                    'Rehearsal Attendance',
                    'Individual Attendance',
                    'Absence Patterns',
                    'Performance Attendance'
                ],
                'Music Reports' => [
                    'Music Library Catalog',
                    'Term Assignments',
                    'Usage Statistics',
                    'Missing Materials'
                ]
            ],
            'recent_exports' => [
                ['report' => 'Member Directory', 'date' => '2024-03-15', 'format' => 'PDF'],
                ['report' => 'Attendance Summary', 'date' => '2024-03-10', 'format' => 'Excel'],
                ['report' => 'Payment History', 'date' => '2024-03-08', 'format' => 'CSV']
            ],
            'quick_stats' => [
                'reports_generated' => 47,
                'data_exports' => 23,
                'custom_reports' => 8,
                'scheduled_reports' => 3
            ]
        ];

        return view('admin.reports', compact('reportsData'));
    }

    public function communications()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $communicationsData = [
            'email_templates' => [
                [
                    'name' => 'Rehearsal Reminder',
                    'type' => 'Automated',
                    'last_used' => '2024-03-14',
                    'usage_count' => 156,
                    'status' => 'Active'
                ],
                [
                    'name' => 'Payment Due Notice',
                    'type' => 'Automated',
                    'last_used' => '2024-03-01',
                    'usage_count' => 89,
                    'status' => 'Active'
                ],
                [
                    'name' => 'Welcome New Member',
                    'type' => 'Manual',
                    'last_used' => '2024-02-28',
                    'usage_count' => 12,
                    'status' => 'Active'
                ]
            ],
            'recent_communications' => [
                [
                    'subject' => 'Rehearsal Tomorrow - Spring Concert Prep',
                    'recipients' => 85,
                    'sent_date' => '2024-03-14',
                    'open_rate' => '94%',
                    'type' => 'Automated'
                ],
                [
                    'subject' => 'Payment Reminder - March Dues',
                    'recipients' => 12,
                    'sent_date' => '2024-03-10',
                    'open_rate' => '87%',
                    'type' => 'Automated'
                ],
                [
                    'subject' => 'Spring Concert Information',
                    'recipients' => 85,
                    'sent_date' => '2024-03-05',
                    'open_rate' => '96%',
                    'type' => 'Manual'
                ]
            ],
            'communication_stats' => [
                'emails_sent' => 1247,
                'average_open_rate' => '91%',
                'active_templates' => 8,
                'scheduled_emails' => 3
            ],
            'notification_settings' => [
                'rehearsal_reminders' => true,
                'payment_notifications' => true,
                'absence_confirmations' => true,
                'music_updates' => true,
                'performance_alerts' => true
            ]
        ];

        return view('admin.communications', compact('communicationsData'));
    }

    public function settings()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $settingsData = [
            'organization' => [
                'name' => 'Harmony Voices Choir',
                'founded' => '2010',
                'director' => 'Sarah Mitchell',
                'location' => 'Community Arts Center',
                'website' => 'www.harmonyvoices.org',
                'email' => 'info@harmonyvoices.org',
                'phone' => '(555) 123-SING'
            ],
            'system_settings' => [
                'timezone' => 'America/New_York',
                'date_format' => 'MM/DD/YYYY',
                'currency' => 'USD',
                'language' => 'English',
                'backup_frequency' => 'Daily',
                'session_timeout' => '30 minutes'
            ],
            'notification_preferences' => [
                'email_notifications' => true,
                'sms_notifications' => false,
                'push_notifications' => true,
                'reminder_frequency' => '24 hours',
                'absence_deadline' => '2 hours'
            ],
            'financial_settings' => [
                'monthly_dues' => 150.00,
                'late_fee' => 25.00,
                'payment_methods' => ['Credit Card', 'Bank Transfer', 'Check', 'Cash'],
                'payment_plans' => true,
                'scholarship_program' => true
            ],
            'admin_users' => [
                [
                    'name' => 'Sarah Mitchell',
                    'email' => 'director@harmonychoir.com',
                    'role' => 'Super Admin',
                    'last_login' => '2024-03-15 09:30 AM'
                ],
                [
                    'name' => 'Michael Chen',
                    'email' => 'admin@harmonychoir.com',
                    'role' => 'Full Admin',
                    'last_login' => '2024-03-14 02:15 PM'
                ],
                [
                    'name' => 'Emily Rodriguez',
                    'email' => 'music@harmonychoir.com',
                    'role' => 'Music Admin',
                    'last_login' => '2024-03-13 11:45 AM'
                ]
            ]
        ];

        return view('admin.settings', compact('settingsData'));
    }
}