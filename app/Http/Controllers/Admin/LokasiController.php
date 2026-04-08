<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.lokasi.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.lokasi.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius_meters' => 'required|integer|min:10',
        ]);

        Location::create([
            'name' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_meters' => $request->radius_meters,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.lokasi.index')->with('success', 'Titik Lokasi Kantor berhasil ditambahkan.');
    }

    public function edit(Location $lokasi)
    {
        $location = $lokasi;
        return view('admin.lokasi.form', compact('location'));
    }

    public function update(Request $request, Location $lokasi)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius_meters' => 'required|integer|min:10',
        ]);

        $lokasi->update([
            'name' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_meters' => $request->radius_meters,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.lokasi.index')->with('success', 'Titik Lokasi Kantor berhasil diubah.');
    }

    public function destroy(Location $lokasi)
    {
        $lokasi->delete();
        return redirect()->route('admin.lokasi.index')->with('success', 'Titik Lokasi Kantor berhasil dihapus.');
    }

    public function toggleStatus(Location $lokasi)
    {
        $lokasi->is_active = !$lokasi->is_active;
        $lokasi->save();

        $status = $lokasi->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.lokasi.index')->with('success', "Lokasi {$lokasi->name} berhasil {$status}.");
    }
}
