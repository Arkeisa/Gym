<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminThemeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function show()
    {
        $this->authorize('viewAny', \App\Models\Theme::class);

        $settings = SiteSetting::where('group', 'theme')
            ->pluck('value', 'key')
            ->toArray();

        return view('admin.theme.show', compact('settings'));
    }

    public function update(Request $request)
    {
        $this->authorize('updateAny', \App\Models\Theme::class);

        $request->validate([
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'dark_mode' => 'nullable|boolean',
            'logo' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:512',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'footer_text' => 'nullable|string|max:1000',
        ]);

        $colorFields = ['primary_color', 'secondary_color', 'dark_mode', 'hero_title', 'hero_subtitle', 'footer_text'];

        foreach ($colorFields as $key) {
            $value = $request->input($key);
            if ($value !== null) {
                SiteSetting::updateOrCreate(
                    ['key' => $key, 'group' => 'theme'],
                    ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]
                );
            }
        }

        $fileFields = ['logo', 'favicon'];
        foreach ($fileFields as $key) {
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('theme', 'public');
                SiteSetting::updateOrCreate(
                    ['key' => $key, 'group' => 'theme'],
                    ['value' => $path]
                );
            }
        }

        Cache::forget('theme_settings');

        return back()->with('success', 'تنظیمات پوسته با موفقیت به‌روزرسانی شد.');
    }

    public function clearCache()
    {
        $this->authorize('updateAny', \App\Models\Theme::class);

        Cache::forget('theme_settings');

        return back()->with('success', 'کش پوسته پاک شد.');
    }
}
