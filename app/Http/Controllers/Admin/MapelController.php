<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Tampilkan daftar mapel
     */
    public function index()
    {
        $mapels = Mapel::orderBy('grade_level')->orderBy('name')->get();
        return view('admin.mapel.index', compact('mapels'));
    }

    /**
     * Form tambah mapel
     */
    public function create()
    {
        return view('admin.mapel.create');
    }

    /**
     * Simpan mapel baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:255',
            'code'        => 'required|max:50|unique:mapels,code',
            'description' => 'nullable',
            'grade_level' => 'required|integer',
        ]);

        Mapel::create($request->all());

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan');
    }

    /**
     * Form edit mapel
     */
    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Update mapel
     */
    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $request->validate([
            'name'        => 'required|max:255',
            'code'        => 'required|max:50|unique:mapels,code,' . $mapel->id,
            'description' => 'nullable',
            'grade_level' => 'required|integer',
        ]);

        $mapel->update($request->all());

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui');
    }

    /**
     * Hapus mapel
     */
    public function destroy($id)
    {
        Mapel::findOrFail($id)->delete();

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mata pelajaran berhasil dihapus');
    }
}
