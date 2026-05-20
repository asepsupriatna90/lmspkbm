<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        $tables = [
            'exam_attempts',
            'exam_answers',
            'exam_temp_answers',
            'modules',
            'module_sections',
            'posts',
            'pages',
            'galleries',
            'gallery_images',
            'students',
            'tutors',
            'classrooms',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $tableBlueprint) {
                    $tableBlueprint->softDeletes();
                });
            }
        }
    }

    public function down()
    {
        $tables = [
            'exam_attempts',
            'exam_answers',
            'exam_temp_answers',
            'modules',
            'module_sections',
            'posts',
            'pages',
            'galleries',
            'gallery_images',
            'students',
            'tutors',
            'classrooms',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $tableBlueprint) {
                    $tableBlueprint->dropSoftDeletes();
                });
            }
        }
    }
};
