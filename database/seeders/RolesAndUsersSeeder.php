<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'manage products',
            'manage stock',
            'manage recipes',
            'manage orders',
            'manage users',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $warehouse = Role::firstOrCreate(['name' => 'warehouse']);
        $warehouse->syncPermissions(['manage stock', 'manage recipes', 'manage orders', 'view reports']);

        $sales = Role::firstOrCreate(['name' => 'sales']);
        $sales->syncPermissions(['manage orders', 'view reports']);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Quản trị viên', 'password' => bcrypt('password')]
        );
        $adminUser->assignRole('admin');

        $warehouseUser = User::firstOrCreate(
            ['email' => 'kho@example.com'],
            ['name' => 'Nhân viên kho', 'password' => bcrypt('password')]
        );
        $warehouseUser->assignRole('warehouse');

        $salesUser = User::firstOrCreate(
            ['email' => 'sales@example.com'],
            ['name' => 'Nhân viên bán hàng', 'password' => bcrypt('password')]
        );
        $salesUser->assignRole('sales');
    }
}
