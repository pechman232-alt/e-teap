<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeddingSetting;
use Illuminate\Http\Request;

class WeddingSettingController extends Controller
{
    public function index()
    {
        $settings = WeddingSetting::all()->keyBy('setting_key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'groom_name_km' => 'nullable|string|max:255',
            'groom_name_en' => 'nullable|string|max:255',

            'bride_name_km' => 'nullable|string|max:255',
            'bride_name_en' => 'nullable|string|max:255',

            'groom_father_name' => 'nullable|string|max:255',
            'groom_mother_name' => 'nullable|string|max:255',
            'bride_father_name' => 'nullable|string|max:255',
            'bride_mother_name' => 'nullable|string|max:255',

            'wedding_date' => 'nullable|date',
            'wedding_venue' => 'nullable|string|max:255',
            'google_maps_url' => 'nullable|url|max:2000',

            'contact_phone' => 'nullable|string|max:50',
            'contact_phone_2' => 'nullable|string|max:50',

            'welcome_message_km' => 'nullable|string',
            'welcome_message_en' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            WeddingSetting::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $value,
                    'group_name' => 'wedding',
                    'is_public' => true,
                ]
            );
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Wedding settings updated successfully!');
    }
}
