<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CounselingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function adminDashboard(): View
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalKonselors = User::where('role', 'konselor')->count();
        $totalSessions = CounselingSchedule::count();
        $pendingSessions = CounselingSchedule::pending()->count();
        $completedSessions = CounselingSchedule::completed()->count();
        $todaySessions = CounselingSchedule::today()->count();

        // Recent sessions
        $recentSessions = CounselingSchedule::with(['user', 'konselor'])
            ->latest()
            ->take(10)
            ->get();

        // Monthly stats for chart
        $monthlyStats = CounselingSchedule::selectRaw("
                EXTRACT(MONTH FROM waktu_mulai) as month,
                COUNT(*) as total,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed
            ")
            ->whereYear('waktu_mulai', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalKonselors', 
            'totalSessions',
            'pendingSessions',
            'completedSessions',
            'todaySessions',
            'recentSessions',
            'monthlyStats'
        ));
    }

    /**
     * Show konselor dashboard
     */
    public function konselorDashboard(): View
    {
        $konselor = User::where('role', 'konselor')->first();
        
        $totalSessions = $konselor->konselorSessions()->count();
        $pendingSessions = $konselor->konselorSessions()->pending()->count();
        $confirmedSessions = $konselor->konselorSessions()->confirmed()->count();
        $completedSessions = $konselor->konselorSessions()->completed()->count();
        $todaySessions = $konselor->konselorSessions()->today()->count();
        
        // Average rating
        $averageRating = $konselor->konselorSessions()
            ->whereNotNull('rating')
            ->avg('rating');

        // Upcoming sessions
        $upcomingSessions = $konselor->konselorSessions()
            ->with('user')
            ->upcoming()
            ->orderBy('waktu_mulai')
            ->take(5)
            ->get();

        // Recent completed sessions
        $recentCompletedSessions = $konselor->konselorSessions()
            ->with('user')
            ->completed()
            ->orderBy('waktu_selesai', 'desc')
            ->take(5)
            ->get();

        // Today's schedule
        $todaySchedule = $konselor->konselorSessions()
            ->with('user')
            ->today()
            ->orderBy('waktu_mulai')
            ->get();

        return view('konselor.dashboard', compact(
            'totalSessions',
            'pendingSessions',
            'confirmedSessions',
            'completedSessions',
            'todaySessions',
            'averageRating',
            'upcomingSessions',
            'recentCompletedSessions',
            'todaySchedule'
        ));
    }

    /**
     * Show user dashboard
     */
    public function userDashboard(): View
    {
        $user = User::where('role', 'user')->first();

        
        $totalSessions = $user->counselingSessions()->count();
        $pendingSessions = $user->counselingSessions()->pending()->count();
        $confirmedSessions = $user->counselingSessions()->confirmed()->count();
        $completedSessions = $user->counselingSessions()->completed()->count();

        // Upcoming sessions
        $upcomingSessions = $user->counselingSessions()
            ->with('konselor')
            ->upcoming()
            ->orderBy('waktu_mulai')
            ->take(5)
            ->get();

        // Recent completed sessions
        $recentCompletedSessions = $user->counselingSessions()
            ->with('konselor')
            ->completed()
            ->orderBy('waktu_selesai', 'desc')
            ->take(5)
            ->get();

        // Sessions need testimonials
        $sessionsNeedTestimoni = $user->counselingSessions()
            ->with('konselor')
            ->completed()
            ->whereNull('testimoni')
            ->orderBy('waktu_selesai', 'desc')
            ->take(3)
            ->get();

        // Available konselors
        $availableKonselors = User::where('role', 'konselor')
            ->withCount('konselorSessions')
            ->orderBy('konselor_sessions_count')
            ->take(6)
            ->get();

        return view('user.dashboard', compact(
            'totalSessions',
            'pendingSessions',
            'confirmedSessions',
            'completedSessions',
            'upcomingSessions',
            'recentCompletedSessions',
            'sessionsNeedTestimoni',
            'availableKonselors'
        ));
    }

    /**
     * General dashboard redirect
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard();
            case 'konselor':
                return $this->konselorDashboard();
            case 'user':
                return $this->userDashboard();
            default:
                abort(403, 'Unauthorized access');
        }
    }
}