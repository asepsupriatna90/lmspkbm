<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\User;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {email=admin@local.test} {--password=secret} {--name="Admin"}';

    protected $description = 'Create or reset an admin user for local development';

    public function handle()
    {
        if (! app()->isLocal() && ! config('app.debug')) {
            $this->error('This command is intended for local development only.');
            return 1;
        }

        $email = $this->argument('email');
        $password = $this->option('password');
        $name = $this->option('name') ?? 'Admin';

        DB::beginTransaction();
        try {
            $user = User::withTrashed()->where('email', $email)->first();

            if (! $user) {
                $user = new User();
                $user->email = $email;
            }

            $user->name = $name;
            $user->password = Hash::make($password);
            $user->role = 'admin';
            $user->status = true;
            $user->email_verified_at = Carbon::now();
            if (method_exists($user, 'restore') && $user->trashed()) {
                $user->restore();
            }

            $user->save();

            DB::commit();

            $this->info("Admin user created/updated: {$email}");
            $this->line("Password: {$password}");
            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Failed to create admin user: ' . $e->getMessage());
            return 1;
        }
    }
}
