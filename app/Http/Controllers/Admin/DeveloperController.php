<?php

namespace App\Http\Controllers\Admin;

use App\Models\Developer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeveloperController extends Controller
{
    /**
     * Display a listing of the developers.
     */
    public function index()
    {
        $developers = Developer::all();
        return view('admin.developer.index', compact('developers'));
    }

    /**
     * Show the form for creating a new developer.
     */
    public function create()
    {
        return view('admin.developer.create');
    }

    /**
     * Store a newly created developer in database.
     */
    public function store(Request $request)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'role'       => 'required|string|max:255',
        'bio'        => 'nullable|string',
        'contact'    => 'nullable|array',
        'contact.email' => 'nullable|email',
        'contact.phone' => 'nullable|string|max:20',
        'photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $data = $request->except('photo_path');

    // Upload photo - PERBAIKI INI
    if ($request->hasFile('photo_path')) {
        $data['photo_path'] = $request->file('photo_path')->store('developers', 'public');
    }

    // Pastikan contact array terbentuk dengan benar
    $data['contact'] = [
        'email' => $request->input('contact.email'),
        'phone' => $request->input('contact.phone')
    ];

    Developer::create($data);

    return redirect()->route('admin.developer.index')
        ->with('success', 'Developer berhasil ditambahkan.');
}

    /**
     * Show the form for editing the specified developer.
     */
    public function edit($id)
    {
        $developer = Developer::findOrFail($id);
        return view('admin.developer.edit', compact('developer'));
    }

    /**
     * Update the specified developer.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'role'       => 'required|string|max:255',
            'bio'        => 'nullable|string',
            'contact'    => 'nullable|array',
            'contact.email' => 'nullable|email',
            'contact.phone' => 'nullable|string|max:20',
            'photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_photo' => 'nullable|boolean',
        ]);

        $developer = Developer::findOrFail($id);

        $data = $request->except(['photo_path', 'remove_photo']);

        // Handle photo removal
        if ($request->has('remove_photo') && $request->remove_photo) {
            // delete old photo
            if ($developer->photo_path && Storage::disk('public')->exists($developer->photo_path)) {
                Storage::disk('public')->delete($developer->photo_path);
            }
            $data['photo_path'] = null;
        }

        // Update photo if uploaded
        if ($request->hasFile('photo_path')) {
            // delete old photo
            if ($developer->photo_path && Storage::disk('public')->exists($developer->photo_path)) {
                Storage::disk('public')->delete($developer->photo_path);
            }

            $data['photo_path'] = $request->file('photo_path')->store('developers', 'public');
        }

        $developer->update($data);

        return redirect()->route('admin.developer.index')
            ->with('success', 'Developer berhasil diperbarui.');
    }

    /**
     * Remove the specified developer.
     */
    public function destroy($id)
    {
        $developer = Developer::findOrFail($id);

        // delete photo
        if ($developer->photo_path && Storage::disk('public')->exists($developer->photo_path)) {
            Storage::disk('public')->delete($developer->photo_path);
        }

        $developer->delete();

        return redirect()->route('admin.developer.index')
            ->with('success', 'Developer berhasil dihapus.');
    }
}
