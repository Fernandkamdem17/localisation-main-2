<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $actorRole = Role::firstOrCreate(['name' => 'actor']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        Permission::firstOrCreate(['name' => 'view dashboard']);
        Permission::firstOrCreate(['name' => 'place shipment']);
        Permission::firstOrCreate(['name' => 'view shipments']);
        Permission::firstOrCreate(['name' => 'edit profile']);
        Permission::firstOrCreate(['name' => 'manage customers']);
        Permission::firstOrCreate(['name' => 'manage actors']);
        Permission::firstOrCreate(['name' => 'tracking_agent']);

        $customerRole->givePermissionTo(['place shipment', 'view shipments', 'edit profile', 'tracking_agent']);
        $adminRole->givePermissionTo(['view dashboard', 'view shipments', 'manage customers', 'manage actors']);
    }
}
