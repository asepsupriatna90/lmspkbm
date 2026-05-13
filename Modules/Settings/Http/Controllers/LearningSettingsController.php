<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\LearningSettingsRequest as Request;
use Modules\Settings\Services\SettingService;

class LearningSettingsController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Display learning settings
     */
    public function index()
    {
        $settings = $this->settingService->getGroupedSettings('learning');

        return view('settings::admin.learning.index', [
            'title' => 'Pengaturan Pembelajaran',
            'settings' => $settings,
        ]);
    }

    /**
     * Update learning settings
     */
    public function update(Request $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $this->settingService->set($key, $value, 'learning');
        }

        return back()->with('success', 'Pengaturan pembelajaran berhasil disimpan.');
    }
}
