<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatAbsenController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', date('m'));
        $year  = $request->query('year', date('Y'));

        $attendances = Attendance::where('user_id', Auth::id())
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        // Weekly activity: current week Mon–Sun
        $startOfWeek = Carbon::now()->startOfWeek(); // Monday
        $endOfWeek   = Carbon::now()->endOfWeek();   // Sunday

        $weeklyAttendances = Attendance::where('user_id', Auth::id())
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->get()
            ->keyBy(fn($a) => Carbon::parse($a->date)->format('Y-m-d'));

        // Build 7-day map (Mon to Sun)
        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $day    = $startOfWeek->copy()->addDays($i);
            $key    = $day->format('Y-m-d');
            $record = $weeklyAttendances->get($key);

            $weekDays[] = [
                'date'      => $day,
                'label'     => $day->translatedFormat('D'),  // Senin, Selasa ...
                'day_num'   => $day->format('d'),
                'is_today'  => $day->isToday(),
                'is_past'   => $day->isPast() && !$day->isToday(),
                'is_future' => $day->isFuture(),
                'attendance' => $record,
            ];
        }

        // Monthly summary counts
        $summary = [
            'hadir'  => $attendances->where('status', 'HADIR')->count(),
            'telat'  => $attendances->where('status', 'TELAT')->count(),
            'izin'   => $attendances->whereIn('status', ['IZIN', 'SAKIT'])->count(),
            'total'  => $attendances->count(),
        ];

        return view('mahasiswa.riwayat-absen', compact(
            'attendances', 'month', 'year', 'weekDays', 'summary'
        ));
    }
}

