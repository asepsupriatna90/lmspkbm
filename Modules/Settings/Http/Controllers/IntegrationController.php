<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\IntegrationSettingsRequest as Request;
use Modules\Settings\Services\SettingService;

class IntegrationController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Display integration settings
     */
    public function index()
    {
        $settings = $this->settingService->getGroupedSettings('integration');

        return view('settings::admin.integration.index', [
            'title' => 'Pengaturan Integrasi',
            'settings' => $settings,
        ]);
    }

    /**
     * Update integration settings
     */
    public function update(Request $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $this->settingService->set($key, $value, 'integration');
        }

        return back()->with('success', 'Pengaturan integrasi berhasil disimpan.');
    }
}
