<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Services\SettingService;

class SettingsController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Main settings dashboard
     */
    public function index()
    {
        return view('settings::admin.index', [
            'title' => 'Pengaturan Sistem',
            'description' => 'Kelola semua konfigurasi sistem PKBM Smart Learning Platform Insani',
        ]);
    }
}

