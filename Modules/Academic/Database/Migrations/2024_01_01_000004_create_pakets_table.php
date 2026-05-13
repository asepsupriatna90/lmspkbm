<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // "Paket A", "Paket B", "Paket C"
            $table->string('kode')->unique(); // "A", "B", "C"
            $table->text('description')->nullable();
            $table->enum('level', ['basic', 'intermediate', 'advanced'])->default('basic');
            $table->integer('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->json('competencies')->nullable(); // Learning competencies
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('kode');
            $table->index('level');
            $table->index('is_active');
            $table->index('order');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pakets');
    }
}