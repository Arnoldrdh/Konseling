<?php

namespace App\Http\Controllers\User;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\CounselingSchedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class CounselingController extends Controller
{
    public function index()
    {
        $konselors = User::where('role', 'konselor')->get();
        return view('user.counseling.index', compact('konselors'));
    }

    public function form(Request $request)
    {
        $request->validate([
            'konselor_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
        ]);

        $konselor = User::findOrFail($request->konselor_id);
        $tanggal = Carbon::parse($request->tanggal)->toDateString();

        $existingSchedules = CounselingSchedule::where('konselor_id', $konselor->id)
            ->whereDate('waktu_mulai', $tanggal)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        $availableSlots = $this->generateAvailableSlots($existingSchedules, $tanggal);

        return view('user.counseling.form', [
            'konselor' => $konselor,
            'konselor_id' => $konselor->id,
            'tanggal' => $tanggal,
            'availableSlots' => $availableSlots,
        ]);

    }

    protected function generateAvailableSlots($existingSchedules, $tanggal)
    {
        $slots = [];
        $start = Carbon::parse($tanggal . ' 08:00', 'Asia/Jakarta');
        $end = Carbon::parse($tanggal . ' 17:00', 'Asia/Jakarta');

        while ($start->lt($end)) {
            $slotEnd = (clone $start)->addHour();

            $isBooked = $existingSchedules->contains(function ($schedule) use ($start, $slotEnd) {
                $jadwalMulai = Carbon::parse($schedule->waktu_mulai)->setTimezone('Asia/Jakarta');
                $jadwalSelesai = Carbon::parse($schedule->waktu_selesai)->setTimezone('Asia/Jakarta');

                return $start->lt($jadwalSelesai) && $slotEnd->gt($jadwalMulai);
            });

            $slots[] = [
                'start' => $start->format('H:i'),
                'end' => $slotEnd->format('H:i'),
                'booked' => $isBooked,
            ];

            $start->addMinutes(30);
        }

        return $slots;
    }


    public function store(Request $request)
    {
        $request->validate([
            'konselor_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'topik' => 'required|string|max:255',
            'media' => 'required|in:chat,zoom',
        ]);

        $userId = auth()->id();
        $tanggal = $request->tanggal;
        $startTime = Carbon::parse($tanggal . ' ' . $request->jam_mulai);
        $endTime = (clone $startTime)->addHour();

        // Cek konflik
        $conflict = CounselingSchedule::where('konselor_id', $request->konselor_id)
            ->where('status', '!=', 'canceled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('waktu_mulai', '<', $endTime)
                    ->where('waktu_selesai', '>', $startTime);
            })->exists();

        if ($conflict) {
            return back()->withErrors(['error' => 'Waktu sudah terisi, silakan pilih slot lain.'])->withInput();
        }

        CounselingSchedule::create([
            'user_id' => $userId,
            'konselor_id' => $request->konselor_id,
            'waktu_mulai' => $startTime,
            'waktu_selesai' => $endTime,
            'topik' => $request->topik,
            'status' => 'pending',
            'media' => $request->media,
        ]);

        return redirect()->route('user.counseling.index')->with('success', 'Jadwal berhasil diajukan.');
    }

    //lihatJadwal
    public function mySchedule()
    {
        $schedules = CounselingSchedule::where('user_id', auth()->id())
                        ->orderBy('waktu_mulai', 'asc')
                        ->get();

        return view('user.counseling.my_schedule', compact('schedules'));
    }

    //edit jadwal
    public function edit($id)
    {
        $schedule = CounselingSchedule::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $now = now();
        $selisih = $now->diffInMinutes(Carbon::parse($schedule->waktu_mulai), false);

        if ($selisih < 180) {
            return redirect()->route('user.jadwal-konseling')->withErrors(['error' => 'Jadwal hanya bisa diubah minimal 3 jam sebelum sesi dimulai.']);
        }

        return view('user.counseling.edit', compact('schedule'));
    }


    public function update(Request $request, $id)
    {
        $schedule = CounselingSchedule::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $now = now();
        $selisih = $now->diffInMinutes(Carbon::parse($schedule->waktu_mulai), false);

        if ($selisih < 180) {
            return redirect()->route('user.jadwal-konseling')->withErrors(['error' => 'Jadwal tidak bisa diubah karena terlalu dekat dengan waktu mulai.']);
        }

        $request->validate([
            'topik' => 'required|string|max:255',
            'media' => 'required|in:chat,zoom',
        ]);

        $schedule->update([
            'topik' => $request->topik,
            'media' => $request->media,
        ]);

        return redirect()->route('user.jadwal-konseling')->with('success', 'Jadwal berhasil diperbarui.');
    }

}