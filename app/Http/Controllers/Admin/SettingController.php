<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::firstOrCreate([]);
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $data = $request->validate([
            'restaurant_name' => 'nullable|string',
            'email'           => 'nullable|email',
            'phone'           => 'nullable|string',
            'address'         => 'nullable|string',
            'currency'        => 'required|string',
            'tax'             => 'nullable|numeric',
            'opening_hours'   => 'nullable|string',
            'logo'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        $setting->update($data);

        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
