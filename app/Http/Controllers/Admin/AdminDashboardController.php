<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\CounselingSchedule;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::where('role', 'user')->count(),
            'totalKonselors' => User::where('role', 'konselor')->count(),
            'totalSessions' => CounselingSchedule::count(),
            'todaySessions' => CounselingSchedule::whereDate('waktu_mulai', now())->count(),
            'pendingSessions' => CounselingSchedule::where('status', 'pending')->count(),
            'completedSessions' => CounselingSchedule::where('status', 'completed')->count(),
            'recentSessions' => CounselingSchedule::with(['user', 'konselor'])->latest()->take(5)->get(),
        ]);
    }
}

