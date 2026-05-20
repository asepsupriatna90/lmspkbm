<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (Schema::hasTable('kelas') && ! Schema::hasTable('classrooms')) {
            Schema::rename('kelas', 'classrooms');
        }
    }

    public function down()
    {
        if (Schema::hasTable('classrooms') && ! Schema::hasTable('kelas')) {
            Schema::rename('classrooms', 'kelas');
        }
    }
};