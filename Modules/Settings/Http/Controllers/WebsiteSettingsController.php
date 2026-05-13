<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\WebsiteSettingsRequest as Request;
use Modules\Settings\Services\SettingService;

class WebsiteSettingsController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Display website settings
     */
    public function index()
    {
        $settings = $this->settingService->getGroupedSettings('website');

        return view('settings::admin.website.index', [
            'title' => 'Pengaturan Website',
            'settings' => $settings,
        ]);
    }

    /**
     * Update website settings
     */
    public function update(Request $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $this->settingService->set($key, $value, 'website');
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
