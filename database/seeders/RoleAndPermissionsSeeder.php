<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // product permissions
        Permission::create(['name' => 'view products']);
        Permission::create(['name' => 'create products']);
        Permission::create(['name' => 'edit products']);
        Permission::create(['name' => 'delete products']);


        // order permissions
        Permission::create(['name' => 'view orders']);
        Permission::create(['name' => 'create orders']);
        Permission::create(['name' => 'update orders']);
        Permission::create(['name' => 'cancel orders']);

        // user permissions
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'edit users']);

        // delivery permissions
        Permission::create(['name' => 'view deliveries']);
        Permission::create(['name' => 'update deliveries status']);

        // admin permissions
        $adminPermission = Role::create(['name' => 'admin']);

        $adminPermission->givePermissionTo([
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view orders',
            'update orders',
            'cancel orders',
            'view users',
            'edit users',
            'view deliveries',
            'update deliveries status',
        ]);

        // customer permissions
        $customerPermission = Role::create(['name' => 'customer']);

        $customerPermission->givePermissionTo([
            'view products',
            'create orders',
            'view orders',
            'cancel orders',
        ]);

        // delivery permissions
        $deliveryPermission = Role::create(['name' => 'delivery']);

        $deliveryPermission->givePermissionTo([
            'view deliveries',
            'update deliveries status',
            'view orders',
            'view products',
        ]);
    }
}
