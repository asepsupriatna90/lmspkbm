<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->string('license_key')->unique();
            $table->uuid('installation_id')->nullable()->index();
            $table->string('domain')->nullable();
            $table->string('institution_name')->nullable();
            $table->foreignId('plan_id')->nullable()->constrained('plans')->onDelete('set null');
            $table->enum('status', ['active', 'suspended', 'expired', 'cancelled'])->default('active');
            $table->string('license_type')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('grace_period_until')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamp('offline_cache_expires_at')->nullable();
            $table->string('license_path')->nullable();
            $table->text('signature')->nullable();
            $table->unsignedInteger('max_installations')->default(1);
            $table->boolean('is_transferable')->default(false);
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('licenses');
    }
};
