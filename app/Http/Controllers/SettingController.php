<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::allMosqueSettings();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'mosque_name' => ['required', 'string', 'max:120'],
            'mosque_address' => ['required', 'string', 'max:255'],
            'prayer_city' => ['required', 'string', 'max:80'],
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account' => ['required', 'string', 'max:60'],
            'bank_holder' => ['required', 'string', 'max:120'],
            'treasurer_whatsapp' => ['nullable', 'string', 'max:25'],
        ]);

        if (!empty($validated['treasurer_whatsapp'])) {
            $wa = preg_replace('/\D+/', '', $validated['treasurer_whatsapp']);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
            $validated['treasurer_whatsapp'] = $wa;
        }

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value);
        }

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Pengaturan informasi masjid berhasil disimpan.');
    }
}
