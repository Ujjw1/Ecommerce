<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Product permissions
            'view products',
            'create products',
            'edit products',
            'delete products',
            
            // Category permissions
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            
            // Order permissions
            'view orders',
            'edit orders',
            'delete orders',
            'manage orders',
            
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Role & Permission permissions
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'view permissions',
            'create permissions',
            'edit permissions',
            'delete permissions',
            
            // Coupon permissions
            'view coupons',
            'create coupons',
            'edit coupons',
            'delete coupons',
            
            // Dashboard permissions
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Assign all permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Assign manager permissions
        $managerRole->givePermissionTo([
            'view products',
            'create products',
            'edit products',
            'view categories',
            'create categories',
            'edit categories',
            'view orders',
            'edit orders',
            'manage orders',
            'view coupons',
            'create coupons',
            'edit coupons',
            'view dashboard',
        ]);

        // Assign customer permissions
        $customerRole->givePermissionTo([
            'view products',
            'view categories',
        ]);

        // Assign admin role to existing admin users
        $adminUsers = User::where('is_admin', true)->get();
        foreach ($adminUsers as $user) {
            $user->assignRole('admin');
        }

        // Assign customer role to non-admin users
        $regularUsers = User::where('is_admin', false)->get();
        foreach ($regularUsers as $user) {
            if (!$user->hasAnyRole(['admin', 'manager'])) {
                $user->assignRole('customer');
            }
        }
    }
}
