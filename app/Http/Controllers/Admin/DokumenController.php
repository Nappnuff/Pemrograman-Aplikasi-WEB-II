<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use Illuminate\Http\Request;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = Dokumen::orderBy('name')->get();
        return view('admin.dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        return view('admin.dokumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:255',
            'description' => 'nullable|max:255',
            'is_required' => 'required|boolean'
        ]);

        Dokumen::create($request->all());

        return redirect()->route('admin.dokumens.index')
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        return view('admin.dokumen.edit', compact('dokumen'));
    }

    public function update(Request $request, $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'name'        => 'required|max:255',
            'description' => 'nullable|max:255',
            'is_required' => 'required|boolean'
        ]);

        $dokumen->update($request->all());

        return redirect()->route('admin.dokumens.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Dokumen::findOrFail($id)->delete();

        return redirect()->route('admin.dokumens.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}
