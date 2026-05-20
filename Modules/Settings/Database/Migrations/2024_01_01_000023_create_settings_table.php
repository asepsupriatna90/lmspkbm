<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->enum('type', ['string', 'integer', 'float', 'boolean', 'json', 'array'])->default('string');
                $table->string('group')->default('general'); // general, academic, lms, cbt, notification, etc.
                $table->string('label')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_public')->default(false); // Can be accessed by frontend
                $table->boolean('is_editable')->default(true);
                $table->json('validation_rules')->nullable();
                $table->json('options')->nullable(); // For select/radio inputs
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                // Indexes
                $table->index('key');
                $table->index('group');
                $table->index('is_public');
                $table->index('is_editable');
                $table->index('sort_order');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}