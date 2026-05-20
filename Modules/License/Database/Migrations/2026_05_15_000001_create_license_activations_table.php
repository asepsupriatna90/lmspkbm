<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('license_activations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('license_id')->constrained('licenses')->cascadeOnDelete();
            $table->string('domain_activated');
            $table->string('ip_address')->nullable();
            $table->string('hardware_fingerprint')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['license_id', 'domain_activated']);
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('license_activations');
    }
};