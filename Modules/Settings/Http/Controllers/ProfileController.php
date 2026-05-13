<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\ProfileUpdateRequest as Request;
use Modules\Settings\Services\SettingService;

class ProfileController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Display PKBM profile settings
     */
    public function index()
    {
        $profileSettings = $this->settingService->getGroupedSettings('profile');

        return view('settings::admin.profile.index', [
            'title' => 'Profil PKBM',
            'settings' => $profileSettings,
        ]);
    }

    /**
     * Update profile settings
     */
    public function update(Request $request)
    {
        $validated = $request->validated();

        // Handle logo upload
        if ($request->hasFile('school_logo')) {
            $logoPath = $request->file('school_logo')->store('logo', 'public');
            $validated['school_logo'] = $logoPath;
        }

        // Handle favicon upload
        if ($request->hasFile('school_favicon')) {
            $faviconPath = $request->file('school_favicon')->store('favicon', 'public');
            $validated['school_favicon'] = $faviconPath;
        }

        // Store settings
        foreach ($validated as $key => $value) {
            $this->settingService->set($key, $value, 'profile');
        }

        return redirect()->route('settings.profile.index')
            ->with('success', 'Profil PKBM berhasil diperbarui.');
    }
}
