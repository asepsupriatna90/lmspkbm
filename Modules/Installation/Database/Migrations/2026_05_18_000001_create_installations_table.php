<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('system_installations', function (Blueprint $table) {
            $table->id();
            $table->uuid('installation_id')->unique();
            $table->string('domain')->unique();
            $table->string('server_fingerprint');
            $table->string('app_name');
            $table->string('institution_name');
            $table->string('app_version')->nullable();
            $table->timestamp('installed_at')->nullable();
            $table->string('current_plan')->default('free');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('system_installations');
    }
};
