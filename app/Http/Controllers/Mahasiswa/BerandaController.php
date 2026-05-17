<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Location;
use App\Models\Shift;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();
            
        $shift = Shift::where('is_active', true)->first();
        $location = Location::where('is_active', true)->first();

        return view('mahasiswa.beranda', compact('attendance', 'shift', 'location'));
    }

    public function absenPage()
    {
        $user = Auth::user();
        $today = Carbon::today();
        
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->with('shift')
            ->first();
            
        $shifts = Shift::where('is_active', true)->orderBy('checkin_start')->get();
        $location = Location::where('is_active', true)->first();

        return view('mahasiswa.absen', compact('attendance', 'shifts', 'location'));
    }

    public function checkin(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'accuracy' => 'required|numeric',
            'location_id' => 'required|exists:locations,id',
            'shift_id' => 'required|exists:shifts,id',
        ]);

        $user = Auth::user();
        $today = Carbon::today();
        
        $existingAttendance = Attendance::where('user_id', $user->id)->whereDate('date', $today)->first();
        if ($existingAttendance) {
            return response()->json(['message' => 'Anda sudah absen hari ini'], 400);
        }

        $location = Location::findOrFail($request->location_id);
        $shift = Shift::findOrFail($request->shift_id);
        
        // Validate radius
        $distance = $this->attendanceService->calculateDistance(
            $request->lat, $request->lng,
            $location->latitude, $location->longitude
        );

        if ($distance > $location->radius_meters) {
            return response()->json([
                'message' => "Anda berada di luar jangkauan (± {$distance}m). Batas: {$location->radius_meters}m"
            ], 400);
        }

        // Validate time
        $now = Carbon::now();
        $status = 'HADIR';
        $checkinTime = Carbon::createFromFormat('H:i:s', $shift->checkin_start);
        $lateTime = Carbon::createFromFormat('H:i:s', $shift->late_after);
        
        if ($now->greaterThan($lateTime)) {
            $status = 'TELAT';
        }

        Attendance::create([
            'user_id' => $user->id,
            'shift_id' => $shift->id,
            'location_id' => $location->id,
            'date' => $today,
            'checkin_time' => $now,
            'checkin_lat' => $request->lat,
            'checkin_lng' => $request->lng,
            'checkin_accuracy' => $request->accuracy,
            'status' => $status
        ]);

        return response()->json(['message' => 'Absen masuk berhasil', 'status' => $status]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'accuracy' => 'required|numeric',
        ]);

        $user = Auth::user();
        $today = Carbon::today();
        
        $attendance = Attendance::where('user_id', $user->id)->whereDate('date', $today)->first();
        if (!$attendance || $attendance->checkout_time) {
            return response()->json(['message' => 'Data absen tidak valid'], 400);
        }

        $location = Location::findOrFail($attendance->location_id);
        $shift = Shift::findOrFail($attendance->shift_id);
        
        // Validate radius
        $distance = $this->attendanceService->calculateDistance(
            $request->lat, $request->lng,
            $location->latitude, $location->longitude
        );

        if ($distance > $location->radius_meters) {
            return response()->json([
                'message' => "Anda berada di luar jangkauan (± {$distance}m). Batas: {$location->radius_meters}m"
            ], 400);
        }

        $now = Carbon::now();
        $checkoutStart = Carbon::createFromFormat('H:i:s', $shift->checkout_start);
        
        if ($now->lessThan($checkoutStart)) {
            $attendance->status = 'PULANG_AWAL';
        }

        $durationMinutes = $now->diffInMinutes($attendance->checkin_time);

        $attendance->update([
            'checkout_time' => $now,
            'checkout_lat' => $request->lat,
            'checkout_lng' => $request->lng,
            'checkout_accuracy' => $request->accuracy,
            'work_duration_minutes' => $durationMinutes
        ]);

        return response()->json(['message' => 'Absen keluar berhasil']);
    }
}
