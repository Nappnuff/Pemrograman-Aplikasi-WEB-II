<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('pages.registration');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'     => 'required|max:255',
            'birth_place'   => 'required|max:255',
            'birth_date'    => 'required|date',
            'email'         => 'required|email|unique:registrations,email',
            'phone'         => 'required|max:20',
            'school_origin' => 'required|max:255',
            'address'       => 'required',
            'status'        => 'required',
            'attachments.*' => 'file|max:2048',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $uploadedFiles[] = $file->store('attachments', 'public');
            }
        }

        Registration::create([
            'full_name'     => $request->full_name,
            'birth_place'   => $request->birth_place,
            'birth_date'    => $request->birth_date,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'school_origin' => $request->school_origin,
            'address'       => $request->address,
            'status'        => $request->status,
            'attachments'   => $uploadedFiles,
        ]);

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil dikirim. Kami akan menghubungi Anda.');
    }
}