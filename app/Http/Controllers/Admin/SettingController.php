<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'hero_image']);

        // Handle settings that are text/value
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Handle file upload for hero_image
        if ($request->hasFile('hero_image')) {
            $request->validate([
                'hero_image' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            ]);

            $oldImage = Setting::where('key', 'hero_image')->first();
            if ($oldImage && $oldImage->value && Storage::disk('public')->exists($oldImage->value)) {
                Storage::disk('public')->delete($oldImage->value);
            }

            $path = $request->file('hero_image')->store('settings', 'public');
            
            Setting::updateOrCreate(
                ['key' => 'hero_image'],
                ['value' => $path]
            );
        }

        // Clear cache so settings reflect immediately (assuming we use setting() helper with cache in the future)
        Cache::forget('settings');

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
