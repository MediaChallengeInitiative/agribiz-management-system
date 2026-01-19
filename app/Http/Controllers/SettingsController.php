<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        return view('settings.index');
    }

    /**
     * Update system settings.
     */
    public function update(Request $request)
    {
        // TODO: Implement settings update logic
        return redirect()->route('settings.index')
                        ->with('success', 'Settings updated successfully!');
    }
}
