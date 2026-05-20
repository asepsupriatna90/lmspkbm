<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->enum('type', ['text', 'image', 'json'])->default('text');
            $table->enum('group', ['general', 'academic', 'license'])->default('general');
            $table->timestamps();

            $table->index('group');
        });
    }

    public function down()
    {
        Schema::dropIfExists('general_settings');
    }
};
