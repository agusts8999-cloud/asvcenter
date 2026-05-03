<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        $guard = 'web';

        foreach (['view', 'create', 'update', 'delete', 'mail'] as $action) {
            Permission::query()->firstOrCreate(
                ['name' => "reference_notes.{$action}", 'guard_name' => $guard]
            );
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $allRefNames = [
            'reference_notes.view',
            'reference_notes.create',
            'reference_notes.update',
            'reference_notes.delete',
            'reference_notes.mail',
        ];

        $adminNames = $allRefNames;
        $userNames = [
            'reference_notes.view',
            'reference_notes.create',
            'reference_notes.update',
            'reference_notes.mail',
        ];

        $refPerms = fn (array $names): \Illuminate\Support\Collection => Permission::query()
            ->where('guard_name', $guard)
            ->whereIn('name', $names)
            ->get();

        foreach (Role::query()->where('guard_name', $guard)->cursor() as $role) {
            if ($role->name === 'superadmin') {
                $role->givePermissionTo($refPerms($allRefNames));

                continue;
            }

            if ($role->name === 'admin') {
                $role->givePermissionTo($refPerms($adminNames));

                continue;
            }

            if ($role->name === 'user') {
                $role->givePermissionTo($refPerms($userNames));

                continue;
            }

            if ($role->hasPermissionTo('services.view')) {
                $role->givePermissionTo('reference_notes.view');
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Izin reference_notes tetap dipakai aplikasi; tidak dihapus di rollback.
    }
};
