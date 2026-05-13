<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemConfigsTable extends Migration
{
    public function up()
    {
        Schema::create('system_configs', function (Blueprint $table) {
            $table->id();
            $table->string('config_key')->unique();
            $table->longText('config_value')->nullable();
            $table->string('category')->default('general');
            $table->string('data_type')->default('string');
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();

            $table->index('category');
            $table->index('config_key');
        });
    }

    public function down()
    {
        Schema::dropIfExists('system_configs');
    }
}
