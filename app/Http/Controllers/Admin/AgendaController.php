<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // INDEX
    public function index()
    {
        $agendas = Agenda::latest()->paginate(10);
        return view('admin.agenda.index', compact('agendas'));
    }

    // CREATE
    public function create()
    {
        return view('admin.agenda.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'event_date'   => 'required|date',
            'photos.*'     => 'image|mimes:jpg,jpeg,png|max:2048',
            'is_public'    => 'boolean',
        ]);

        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photos[] = $file->store('agenda_photos', 'public');
            }
        }

        Agenda::create([
            'title'       => $request->title,
            'description' => $request->description,
            'event_date'  => $request->event_date,
            'photos'      => $photos,
            'is_public'   => $request->is_public ? true : false,
        ]);

        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    // EDIT
    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    // UPDATE
    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'event_date'   => 'required|date',
            'photos.*'     => 'image|mimes:jpg,jpeg,png|max:2048',
            'is_public'    => 'boolean',
        ]);

        $photos = $agenda->photos ?? [];

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photos[] = $file->store('agenda_photos', 'public');
            }
        }

        $agenda->update([
            'title'       => $request->title,
            'description' => $request->description,
            'event_date'  => $request->event_date,
            'photos'      => $photos,
            'is_public'   => $request->is_public ? true : false,
        ]);

        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }
}