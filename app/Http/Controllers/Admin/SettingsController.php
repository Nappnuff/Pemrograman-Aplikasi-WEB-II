<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_name' => 'required',
            'address' => 'required',
            'logo' => 'nullable|image|max:2048',
        ]);

        $setting = Setting::first();

        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($setting->logo && file_exists(public_path('storage/' . $setting->logo))) {
                unlink(public_path('storage/' . $setting->logo));
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        $setting->update($data);

        return back()->with('success', 'Settings updated successfully!');
    }
}
