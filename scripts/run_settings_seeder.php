<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Manually require seeder and model to avoid composer autoload mapping issues
require_once __DIR__.'/../Modules/Settings/Models/Setting.php';
require_once __DIR__.'/../Modules/Settings/Database/Seeders/SettingsSeeder.php';

$seeder = new Modules\Settings\Database\Seeders\SettingsSeeder();
$seeder->run();

echo "Settings seeder executed.\n";
