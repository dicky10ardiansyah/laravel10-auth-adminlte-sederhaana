<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $registrationEnabled = Setting::where('key', 'registration_enabled')->first()->value;
        return view('settings.index', compact('registrationEnabled'));
    }

    // Update status registrasi
    public function toggleRegistration(Request $request)
    {
        $setting = Setting::where('key', 'registration_enabled')->first();
        $setting->value = $request->input('status'); // 1 atau 0
        $setting->save();

        return redirect()->back()->with('message', 'Registration status updated!');
    }
}
