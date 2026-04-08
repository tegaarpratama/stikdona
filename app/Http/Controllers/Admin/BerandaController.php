<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $totalEmployees = User::where('is_active', true)->count();
        $totalLocations = Location::where('is_active', true)->count();
        
        $todayAttendances = Attendance::whereDate('date', $today)->get();
        $presentCount = $todayAttendances->where('status', 'HADIR')->count();
        $lateCount = $todayAttendances->where('status', 'TELAT')->count();
        
        // Dummy Data for Demo (Last 7 Days)
        $chartLabels = [];
        $chartHadir = [];
        $chartTelat = [];
        $chartAlpha = [];
        
        // Mocking various scenarios for the last 7 days
        $mockData = [
            ['h' => 45, 't' => 10, 'a' => 5], // 6 days ago
            ['h' => 50, 't' => 5,  'a' => 5], // 5 days ago
            ['h' => 40, 't' => 15, 'a' => 5], // 4 days ago
            ['h' => 55, 't' => 2,  'a' => 3], // 3 days ago
            ['h' => 30, 't' => 20, 'a' => 10], // 2 days ago
            ['h' => 48, 't' => 7,  'a' => 5], // Yesterday
            ['h' => $presentCount, 't' => $lateCount, 'a' => max(0, $totalEmployees - ($presentCount + $lateCount))], // Today
        ];

        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::today()->subDays(6 - $i);
            $chartLabels[] = $date->translatedFormat('D');
            
            $chartHadir[] = $mockData[$i]['h'];
            $chartTelat[] = $mockData[$i]['t'];
            $chartAlpha[] = $mockData[$i]['a'];
        }

        return view('admin.beranda', compact(
            'totalEmployees',
            'totalLocations',
            'presentCount',
            'lateCount',
            'todayAttendances',
            'chartLabels',
            'chartHadir',
            'chartTelat',
            'chartAlpha'
        ));
    }

    /**
     * Polling method for Real-time updates
     */
    public function getStats()
    {
        $today = Carbon::today();
        $totalEmployees = User::where('is_active', true)->count();
        $todayAttendances = Attendance::whereDate('date', $today)->get();
        
        return response()->json([
            'totalEmployees' => $totalEmployees,
            'presentCount' => $todayAttendances->where('status', 'HADIR')->count(),
            'lateCount' => $todayAttendances->where('status', 'TELAT')->count(),
            'totalLocations' => Location::where('is_active', true)->count(),
            'notifCount' => 3, // Placeholder for actual notifications
        ]);
    }
}
