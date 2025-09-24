<?php

namespace App\Http\Controllers\Konselor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\CounselingSchedule;

class ScheduleController extends Controller
{
    public function dashboard()
    {
        $konselorId = Auth::id();

        // Jadwal hari ini
        $today = Carbon::today();
        $todaySchedule = CounselingSchedule::with('user')
            ->where('konselor_id', $konselorId)
            ->whereDate('waktu_mulai', $today)
            ->orderBy('waktu_mulai', 'asc')
            ->get()
            ->map(function ($item) {
                $item->time_range = $item->waktu_mulai->format('H:i') . ' - ' . $item->waktu_selesai->format('H:i');
                $item->status_display = ucfirst($item->status);
                $item->metode = ucfirst($item->media);
                return $item;
            });

        // Riwayat konseling terakhir
        $recentSessions = CounselingSchedule::with('user')
            ->where('konselor_id', $konselorId)
            ->where('status', 'completed')
            ->latest('waktu_selesai')
            ->take(5)
            ->get();

        return view('konselor.dashboard', compact('todaySchedule', 'recentSessions'));
    }

    public function index()
    {
        $schedules = CounselingSchedule::with('user')
            ->where('konselor_id', Auth::id())
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        return view('konselor.schedule.index', compact('schedules'));
    }

    public function show($id)
    {
        $schedule = CounselingSchedule::with('user')
            ->where('id', $id)
            ->where('konselor_id', Auth::id())
            ->firstOrFail();

        return view('konselor.schedule.show', compact('schedule'));
    }

    public function confirm(Request $request, $id)
    {
        $schedule = CounselingSchedule::where('id', $id)
            ->where('konselor_id', Auth::id())
            ->firstOrFail();

        $schedule->status = 'confirmed';
        $schedule->save();

        return response()->json(['success' => true]);
    }

    public function cancel(Request $request, $id)
    {
        $schedule = CounselingSchedule::where('id', $id)
            ->where('konselor_id', Auth::id())
            ->firstOrFail();

        $schedule->status = 'cancelled';
        $schedule->catatan = $request->input('reason');
        $schedule->save();

        return response()->json(['success' => true]);
    }

    public function startSession($id)
    {
        $schedule = CounselingSchedule::where('id', $id)
            ->where('konselor_id', Auth::id())
            ->firstOrFail();

        $schedule->status = 'in_progress';
        $schedule->save();

        return redirect()->route('konselor.schedule.show', $id)->with('success', 'Sesi dimulai.');
    }

    public function sessions(Request $request)
    {
        $status = $request->get('status', 'completed');

        $sessions = CounselingSchedule::with('user')
            ->where('konselor_id', Auth::id())
            ->where('status', $status)
            ->orderBy('waktu_mulai', 'desc')
            ->get();

        return view('konselor.schedule.sessions', compact('sessions', 'status'));
    }

}
