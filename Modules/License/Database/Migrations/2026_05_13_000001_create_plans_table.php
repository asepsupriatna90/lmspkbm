<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up()
	{
		Schema::create('plans', function (Blueprint $table) {
			$table->id();
			$table->string('name')->unique();
			$table->string('slug')->unique();
			$table->text('description')->nullable();
			$table->decimal('price_monthly', 10, 2)->default(0);

			$table->unsignedInteger('max_students')->nullable();
			$table->unsignedInteger('max_tutors')->nullable();
			$table->unsignedInteger('max_storage_mb')->nullable();
			$table->unsignedInteger('max_classes')->nullable();

			$table->boolean('has_cbt')->default(false);
			$table->boolean('has_certificate')->default(false);
			$table->boolean('has_reporting')->default(false);
			$table->boolean('has_api')->default(false);
			$table->boolean('branding_removable')->default(false);

			$table->string('support_level')->default('community');
			$table->boolean('is_active')->default(true);
			$table->json('features')->nullable();
			$table->timestamps();

			$table->index('is_active');
		});
	}

	public function down()
	{
		Schema::dropIfExists('plans');
	}
};


