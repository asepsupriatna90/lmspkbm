<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPengawasToUsersRole extends Migration
{
    public function up()
    {
        // Add 'pengawas' to role enum
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','tutor','siswa','pengawas') NOT NULL DEFAULT 'siswa'");
    }

    public function down()
    {
        // Revert to previous enum (remove pengawas)
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('admin','tutor','siswa') NOT NULL DEFAULT 'siswa'");
    }
}
