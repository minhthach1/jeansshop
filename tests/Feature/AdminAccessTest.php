<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeRole(string $name, array $permissions): Role
    {
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $role = Role::firstOrCreate(['name' => $name]);
        $role->syncPermissions($permissions);

        return $role;
    }

    public function test_sales_user_cannot_access_stock_page(): void
    {
        $this->makeRole('sales', ['manage orders']);
        $user = User::factory()->create();
        $user->assignRole('sales');

        $this->actingAs($user)->get('/admin/stock')->assertForbidden();
    }

    public function test_warehouse_user_can_access_stock_page(): void
    {
        $this->makeRole('warehouse', ['manage stock']);
        $user = User::factory()->create();
        $user->assignRole('warehouse');

        $this->actingAs($user)->get('/admin/stock')->assertOk();
    }

    public function test_warehouse_user_cannot_access_products_page(): void
    {
        $this->makeRole('warehouse', ['manage stock']);
        $user = User::factory()->create();
        $user->assignRole('warehouse');

        $this->actingAs($user)->get('/admin/products')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
