<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToExamTempAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('exam_temp_answers') && !Schema::hasColumn('exam_temp_answers', 'deleted_at')) {
            Schema::table('exam_temp_answers', function (Blueprint $table) {
                $table->softDeletes();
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
        if (Schema::hasTable('exam_temp_answers') && Schema::hasColumn('exam_temp_answers', 'deleted_at')) {
            Schema::table('exam_temp_answers', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}
