<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['name' => 'banks.view']);
        Permission::create(['name' => 'banks.create']);
        Permission::create(['name' => 'banks.edit']);
        Permission::create(['name' => 'banks.delete']);

        Role::create(['name' => 'admin'])
            ->givePermissionTo(['banks.view', 'banks.create', 'banks.edit', 'banks.delete']);

        Role::create(['name' => 'staff'])
            ->givePermissionTo(['banks.view', 'banks.edit']);
    }
}
