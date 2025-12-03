<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Tampilkan daftar admin
     */
    public function index()
    {
        $admins = Admin::all(); 
        return view('admin.admin.index', compact('admins'));
    }

    /**
     * Form tambah admin
     */
    public function create()
    {
        return view('admin.admin.create');
    }

    /**
     * Simpan data admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:admins',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.admin.index')->with('success', 'Admin berhasil ditambahkan');
    }

    /**
     * Form edit admin
     */
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.admin.edit', compact('admin'));
    }

    /**
     * Update admin
     */
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'role'  => 'required',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->role = $request->role;

        if (!empty($request->password)) {
            $request->validate(['password' => 'min:6']);
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('admin.admin.index')->with('success', 'Admin berhasil diperbarui');
    }

    /**
     * Hapus admin
     */
    public function destroy($id)
    {
        Admin::findOrFail($id)->delete();
        return redirect()->route('admin.admin.index')->with('success', 'Admin berhasil dihapus');
    }
}
