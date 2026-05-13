<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\ExamSettingsRequest as Request;
use Modules\Settings\Services\SettingService;

class ExamSettingsController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Display exam (CBT) settings
     */
    public function index()
    {
        $settings = $this->settingService->getGroupedSettings('exam');

        return view('settings::admin.exam.index', [
            'title' => 'Pengaturan Ujian (CBT)',
            'settings' => $settings,
        ]);
    }

    /**
     * Update exam settings
     */
    public function update(Request $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $this->settingService->set($key, $value, 'exam');
        }

        return back()->with('success', 'Pengaturan ujian berhasil disimpan.');
    }
}
