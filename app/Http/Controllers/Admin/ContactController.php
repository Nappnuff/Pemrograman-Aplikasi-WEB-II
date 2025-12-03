<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Tampilkan daftar kontak
     */
    public function index()
    {
        $contacts = Contact::orderBy('id', 'desc')->get();
        return view('admin.contact.index', compact('contacts')); // Hapus 's'
    }

    /**
     * Form tambah contact
     */
    public function create()
    {
        return view('admin.contact.create'); // Hapus 's'
    }

    /**
     * Simpan contact
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone'     => 'required|string|max:50',
            'email'     => 'required|email|max:255',
            'address'   => 'required|string',
            'map_embed' => 'nullable|string',
        ]);

        Contact::create($validated);

        return redirect()->route('admin.contact.index') // Hapus 's'
            ->with('success', 'Kontak berhasil ditambahkan');
    }

    /**
     * Form edit contact
     */
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contact.edit', compact('contact'));
    }

    /**
     * Update contact
     */
    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $validated = $request->validate([
            'phone'     => 'required|string|max:50',
            'email'     => 'required|email|max:255',
            'address'   => 'required|string',
            'map_embed' => 'nullable|string',
        ]);

        $contact->update($validated);

        return redirect()->route('admin.contact.index')
            ->with('success', 'Kontak berhasil diperbarui');
    }

    /**
     * Hapus contact
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contact.index')
            ->with('success', 'Kontak berhasil dihapus');
    }
}