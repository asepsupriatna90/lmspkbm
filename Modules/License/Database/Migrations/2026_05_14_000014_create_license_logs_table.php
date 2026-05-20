<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('license_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('license_id')->constrained('licenses')->onDelete('cascade');
            $table->string('action');
            $table->text('description')->nullable();
            $table->string('triggered_by')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['license_id', 'action']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('license_logs');
    }
};
