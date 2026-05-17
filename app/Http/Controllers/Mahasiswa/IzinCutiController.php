<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IzinCutiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = auth()->user()->permissions()->orderBy('leave_date', 'desc')->paginate(10);
        return view('mahasiswa.izin-cuti.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|in:IZIN,SAKIT,CUTI',
            'leave_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:leave_date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $data = [
            'user_id' => auth()->id(),
            'leave_type' => $request->leave_type,
            'leave_date' => $request->leave_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'PENDING'
        ];

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('permissions', 'public');
            $data['attachment_url'] = $path;
        }

        \App\Models\Permission::create($data);

        return redirect()->route('mahasiswa.izin.index')->with('success', 'Pengajuan izin/cuti berhasil dikoordinasikan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
