<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('licenses', function (Blueprint $table) {
            if (! Schema::hasColumn('licenses', 'highest_known_timestamp')) {
                $table->timestamp('highest_known_timestamp')->nullable()->after('offline_cache_expires_at');
            }
        });
    }

    public function down()
    {
        Schema::table('licenses', function (Blueprint $table) {
            if (Schema::hasColumn('licenses', 'highest_known_timestamp')) {
                $table->dropColumn('highest_known_timestamp');
            }
        });
    }
};
