<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Location;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceService
{
    // R = 6371e3 in helper or just use simple Haversine
    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371000;
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dphi = deg2rad($lat2 - $lat1);
        $dlambda = deg2rad($lon2 - $lon1);

        $a = sin($dphi / 2) * sin($dphi / 2) +
            cos($phi1) * cos($phi2) *
            sin($dlambda / 2) * sin($dlambda / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return (int) round($R * $c);
    }
}
