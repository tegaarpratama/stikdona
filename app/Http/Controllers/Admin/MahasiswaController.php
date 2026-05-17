<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        $mahasiswa = User::with('shift')->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('employee_id', 'like', "%{$search}%");
        })->orderBy('created_at', 'desc')->paginate(10);
        
        $shifts = \App\Models\Shift::all();
        
        return view('admin.mahasiswa.index', compact('mahasiswa', 'search', 'shifts'));
    }

    public function create()
    {
        $shifts = \App\Models\Shift::all();
        return view('admin.mahasiswa.create', compact('shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => ['required', Password::min(8)->letters()->numbers()],
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'shift_id' => 'nullable|exists:shifts,id',
        ]);

        $employee_id = User::generateEmployeeId();

        User::create([
            'employee_id' => $employee_id,
            'shift_id' => $request->shift_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'department' => $request->department,
            'position' => $request->position,
            'is_active' => $request->has('is_active'),
            'must_change_password' => true,
        ]);

        return redirect()->route('admin.mahasiswa.index')->with('success', "Mahasiswa berhasil ditambahkan dengan NIM: $employee_id");
    }

    public function edit(User $mahasiswa)
    {
        $shifts = \App\Models\Shift::all();
        return view('admin.mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
            'shifts' => $shifts
        ]);
    }

    public function update(Request $request, User $mahasiswa)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $mahasiswa->id,
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'shift_id' => 'nullable|exists:shifts,id',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'position' => $request->position,
            'shift_id' => $request->shift_id,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => [Password::min(8)->letters()->numbers()],
            ]);
            $data['password'] = Hash::make($request->password);
            $data['must_change_password'] = true;
        }

        $mahasiswa->update($data);

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate.');
    }

    public function destroy(User $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function toggleStatus(User $mahasiswa)
    {
        $mahasiswa->update([
            'is_active' => !$mahasiswa->is_active
        ]);

        $status = $mahasiswa->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun {$mahasiswa->name} berhasil {$status}.");
    }
}
