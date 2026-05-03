<?php

namespace Database\Seeders;

use App\Models\FxRate;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $guard = 'web';

        $entities = ['vendors', 'accounts', 'services', 'subscriptions', 'transactions', 'customers', 'sales', 'users'];
        $actions = ['view', 'create', 'update', 'delete'];

        foreach ($entities as $entity) {
            foreach ($actions as $action) {
                Permission::query()->firstOrCreate(
                    ['name' => "{$entity}.{$action}", 'guard_name' => $guard]
                );
            }
        }

        foreach (['bank_accounts', 'deposits'] as $entity) {
            foreach ($actions as $action) {
                Permission::query()->firstOrCreate(
                    ['name' => "{$entity}.{$action}", 'guard_name' => $guard]
                );
            }
        }

        foreach (['reference_notes'] as $entity) {
            foreach ($actions as $action) {
                Permission::query()->firstOrCreate(
                    ['name' => "{$entity}.{$action}", 'guard_name' => $guard]
                );
            }
        }

        Permission::query()->firstOrCreate(['name' => 'reference_notes.mail', 'guard_name' => $guard]);

        Permission::query()->firstOrCreate(['name' => 'dashboard.view', 'guard_name' => $guard]);
        Permission::query()->firstOrCreate(['name' => 'settings.manage', 'guard_name' => $guard]);
        Permission::query()->firstOrCreate(['name' => 'fx_rate.update', 'guard_name' => $guard]);

        $superadmin = Role::query()->firstOrCreate(['name' => 'superadmin', 'guard_name' => $guard]);
        $admin = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => $guard]);
        $userRole = Role::query()->firstOrCreate(['name' => 'user', 'guard_name' => $guard]);

        $superadmin->syncPermissions(Permission::query()->where('guard_name', $guard)->get());

        $adminPermissions = Permission::query()
            ->where('guard_name', $guard)
            ->where('name', 'not like', 'users.%')
            ->where('name', '<>', 'settings.manage')
            ->get();
        $admin->syncPermissions($adminPermissions);

        $userRole->syncPermissions([
            'dashboard.view',
            'vendors.view',
            'accounts.view',
            'services.view',
            'subscriptions.view',
            'transactions.view',
            'customers.view',
            'sales.view',
            'bank_accounts.view',
            'deposits.view',
            'reference_notes.view',
            'reference_notes.create',
            'reference_notes.update',
            'reference_notes.mail',
        ]);

        $password = (string) env('SUPERADMIN_PASSWORD', 'ChangeMe!123');

        $superUser = User::query()->firstOrCreate(
            ['email' => 'superadmin@asvcenter.test'],
            [
                'name' => 'Super Admin',
                'password' => $password,
            ]
        );
        $superUser->syncRoles(['superadmin']);

        $adminUser = User::query()->firstOrCreate(
            ['email' => 'admin@asvcenter.test'],
            [
                'name' => 'Admin',
                'password' => (string) env('ADMIN_PASSWORD', 'ChangeMe!123'),
            ]
        );
        $adminUser->syncRoles(['admin']);

        $normalUser = User::query()->firstOrCreate(
            ['email' => 'user@asvcenter.test'],
            [
                'name' => 'User',
                'password' => (string) env('USER_PASSWORD', 'ChangeMe!123'),
            ]
        );
        $normalUser->syncRoles(['user']);

        $this->seedInitialFxRateIfNeeded();
    }

    private function seedInitialFxRateIfNeeded(): void
    {
        if (! Schema::hasTable('fx_rates')) {
            return;
        }

        if (FxRate::query()->exists()) {
            return;
        }

        $fromTx = Transaction::query()
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at')
            ->value('exchange_rate');

        $rate = $fromTx !== null && $fromTx !== '' ? (string) $fromTx : '16000.00';

        FxRate::query()->create([
            'idr_per_usd' => $rate,
            'updated_by' => null,
        ]);
    }
}
