<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->get();

        // Statistics for dashboard
        $stats = [
            'total' => $registrations->count(),
            'pending' => $registrations->where('status', 'pending')->count(),
            'accepted' => $registrations->where('status', 'accepted')->count(),
            'rejected' => $registrations->where('status', 'rejected')->count(),
        ];

        return view('admin.registrations.index', compact('registrations', 'stats'));
    }

    public function create()
    {
        return view('admin.registrations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'     => 'required|string|max:255',
            'birth_place'   => 'nullable|string|max:255',
            'birth_date'    => 'nullable|date',
            'email'         => 'nullable|email|unique:registrations,email',
            'phone'         => 'nullable|string|max:20',
            'school_origin' => 'nullable|string|max:255',
            'address'       => 'nullable|string',
            'status'        => 'required|in:pending,accepted,rejected',
            'attachments.*' => 'nullable|file|max:2048',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $uploadedFiles[] = $file->store('registrations/attachments', 'public');
            }
        }

        Registration::create([
            'full_name'     => $validated['full_name'],
            'birth_place'   => $validated['birth_place'],
            'birth_date'    => $validated['birth_date'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'school_origin' => $validated['school_origin'],
            'address'       => $validated['address'],
            'status'        => $validated['status'],
            'attachments'   => $uploadedFiles,
        ]);

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Data pendaftaran berhasil ditambahkan.');
    }

    public function show($id)
    {
        $registration = Registration::findOrFail($id);
        return view('admin.registrations.show', compact('registration'));
    }

    public function edit($id)
    {
        $registration = Registration::findOrFail($id);
        return view('admin.registrations.edit', compact('registration'));
    }

    public function update(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);

        $validated = $request->validate([
            'full_name'     => 'required|string|max:255',
            'birth_place'   => 'nullable|string|max:255',
            'birth_date'    => 'nullable|date',
            'email'         => 'nullable|email|unique:registrations,email,' . $registration->id,
            'phone'         => 'nullable|string|max:20',
            'school_origin' => 'nullable|string|max:255',
            'address'       => 'nullable|string',
            'status'        => 'required|in:pending,accepted,rejected',
            'attachments.*' => 'nullable|file|max:2048',
        ]);

        $uploadedFiles = $registration->attachments ?? [];

        // Handle new file uploads
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $uploadedFiles[] = $file->store('registrations/attachments', 'public');
            }
        }

        // Handle file deletions
        if ($request->has('delete_attachments')) {
            foreach ($request->delete_attachments as $fileToDelete) {
                if (($key = array_search($fileToDelete, $uploadedFiles)) !== false) {
                    // Delete file from storage
                    Storage::disk('public')->delete($fileToDelete);
                    unset($uploadedFiles[$key]);
                }
            }
            $uploadedFiles = array_values($uploadedFiles); // Reindex array
        }

        $registration->update([
            'full_name'     => $validated['full_name'],
            'birth_place'   => $validated['birth_place'],
            'birth_date'    => $validated['birth_date'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'school_origin' => $validated['school_origin'],
            'address'       => $validated['address'],
            'status'        => $validated['status'],
            'attachments'   => $uploadedFiles,
        ]);

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);

        // Delete attached files
        if ($registration->attachments) {
            foreach ($registration->attachments as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $registration->delete();

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $registration->update(['status' => $request->status]);

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
