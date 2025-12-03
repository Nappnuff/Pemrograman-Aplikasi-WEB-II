<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    public function index()
    {
        // Ganti all() dengan paginate()
        $teachers = Teacher::paginate(10); // 10 data per halaman
        return view('admin.teachers.index', compact('teachers'));
    }

    // Method lainnya tetap sama...
    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required',
            'email'     => 'required|email',
            'subject'   => 'required',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Upload foto jika ada
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        Teacher::create($validated);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher berhasil ditambahkan');
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name'      => 'required',
            'email'     => 'required|email',
            'subject'   => 'required',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {

            // Hapus foto lama jika ada
            if ($teacher->photo && file_exists(public_path('storage/' . $teacher->photo))) {
                unlink(public_path('storage/' . $teacher->photo));
            }

            // Upload foto baru
            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        $teacher->update($validated);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher berhasil diperbarui');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->photo && file_exists(public_path('storage/' . $teacher->photo))) {
            unlink(public_path('storage/' . $teacher->photo));
        }

        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher berhasil dihapus');
    }
}
