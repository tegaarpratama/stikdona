<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.shift.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shift.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'checkin_start' => 'required|date_format:H:i',
            'checkin_end' => 'required|date_format:H:i',
            'checkout_start' => 'required|date_format:H:i',
            'checkout_end' => 'required|date_format:H:i',
            'late_after' => 'required|date_format:H:i',
        ]);

        $data['is_active'] = $request->has('is_active');
        Shift::create($data);

        return redirect()->route('admin.shifts.index')->with('success', 'Master Shift berhasil ditambahkan.');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shift.form', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'checkin_start' => 'required|date_format:H:i',
            'checkin_end' => 'required|date_format:H:i',
            'checkout_start' => 'required|date_format:H:i',
            'checkout_end' => 'required|date_format:H:i',
            'late_after' => 'required|date_format:H:i',
        ]);

        $data['is_active'] = $request->has('is_active');
        $shift->update($data);

        return redirect()->route('admin.shifts.index')->with('success', 'Master Shift berhasil diubah.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return redirect()->route('admin.shifts.index')->with('success', 'Master Shift berhasil dihapus.');
    }
}
