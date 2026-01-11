<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class AssignDefaultRoleToUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:assign-default-role {--role=Viewer : The role name to assign} {--force : Assign role even if user already has a role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign a default role to users who do not have any roles assigned';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $roleName = $this->option('role');
        $force = $this->option('force');

        // Check if role exists
        $role = Role::where('name', $roleName)->first();
        
        if (!$role) {
            $this->error("Role '{$roleName}' not found. Available roles:");
            $roles = Role::all();
            if ($roles->isEmpty()) {
                $this->error("  No roles found. Please run: php artisan db:seed --class=RolePermissionSeeder");
            } else {
                foreach ($roles as $r) {
                    $this->line("  - {$r->name}");
                }
            }
            return Command::FAILURE;
        }

        // Get users without roles or all users if --force
        $query = User::query();
        if (!$force) {
            $query->doesntHave('roles');
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            $this->info('No users found that need role assignment.');
            return Command::SUCCESS;
        }

        $this->info("Found {$users->count()} user(s) to assign role '{$roleName}'.");

        if (!$this->confirm('Do you want to proceed?', true)) {
            $this->info('Cancelled.');
            return Command::SUCCESS;
        }

        $assigned = 0;
        foreach ($users as $user) {
            if ($force || !$user->roles()->exists()) {
                $user->assignRole($role);
                $assigned++;
                $this->line("Assigned '{$roleName}' role to: {$user->name} ({$user->email})");
            }
        }

        // Clear permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info("Successfully assigned '{$roleName}' role to {$assigned} user(s).");

        return Command::SUCCESS;
    }
}
