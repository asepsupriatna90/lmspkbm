<?php

namespace Modules\Settings\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Settings\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        // Profile
        Setting::setSetting('school_name', 'PKBM Smart Learning Platform', 'profile');
        Setting::setSetting('school_npsn', null, 'profile');
        Setting::setSetting('school_address', '', 'profile');
        Setting::setSetting('school_city', '', 'profile');
        Setting::setSetting('school_province', '', 'profile');
        Setting::setSetting('school_phone', '', 'profile');
        Setting::setSetting('school_email', 'info@example.com', 'profile');

        // Website
        Setting::setSetting('site_name', 'PKBM Smart Learning Platform', 'website');
        Setting::setSetting('site_description', 'Integrated Website + LMS + CBT Platform', 'website');
        Setting::setSetting('site_url', config('app.url'), 'website');
        Setting::setSetting('seo_title', 'PKBM Smart Learning Platform', 'website');
        Setting::setSetting('seo_description', 'Platform Pembelajaran dan Ujian Online Terintegrasi untuk PKBM', 'website');
        Setting::setSetting('seo_keywords', 'PKBM,LMS,CBT', 'website');

        // Learning
        Setting::setSetting('default_semester', 1, 'learning');
        Setting::setSetting('module_approval_required', false, 'learning');
        Setting::setSetting('auto_mark_complete', true, 'learning');
        Setting::setSetting('min_attendance_percentage', 75, 'learning');
        Setting::setSetting('passing_grade', 65, 'learning');

        // Exam
        Setting::setSetting('default_exam_duration', 60, 'exam');
        Setting::setSetting('token_expiration_hours', 24, 'exam');
        Setting::setSetting('passing_score_percentage', 70, 'exam');

        // Integration placeholders
        Setting::setSetting('whatsapp_gateway_enabled', false, 'integration');
        Setting::setSetting('smtp_host', env('MAIL_HOST', 'smtp.example.com'), 'integration');
        Setting::setSetting('smtp_port', env('MAIL_PORT', 587), 'integration');
        Setting::setSetting('smtp_username', env('MAIL_USERNAME', ''), 'integration');
        Setting::setSetting('smtp_password', env('MAIL_PASSWORD', ''), 'integration');
        Setting::setSetting('smtp_from_address', env('MAIL_FROM_ADDRESS', 'noreply@example.com'), 'integration');
        Setting::setSetting('smtp_from_name', env('MAIL_FROM_NAME', 'PKBM Smart Learning Platform'), 'integration');

        // System
        Setting::setSetting('app_debug', config('app.debug'), 'system');
        Setting::setSetting('maintenance_mode', false, 'system');
        Setting::setSetting('log_level', config('logging.default', 'debug'), 'system');
        Setting::setSetting('cache_driver', config('cache.default', 'file'), 'system');
        Setting::setSetting('queue_driver', config('queue.default', 'sync'), 'system');
    }
}
