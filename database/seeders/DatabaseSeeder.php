<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat role
        $owner = Role::create(['name' => 'owner']);
        $staff = Role::create(['name' => 'staff']);

        // Buat permission
        Permission::create(['name' => 'view-dashboard']);
        Permission::create(['name' => 'manage-barang']);
        Permission::create(['name' => 'manage-barang-masuk']);
        Permission::create(['name' => 'manage-barang-keluar']);
        Permission::create(['name' => 'view-report']);
        Permission::create(['name' => 'manage-users']);

        // Berikan semua permission ke owner
        $owner->givePermissionTo(Permission::all());

        // Berikan permission terbatas ke staff
        $staff->givePermissionTo(['view-dashboard', 'manage-barang', 'manage-barang-masuk', 'manage-barang-keluar']);

        // Buat user admin (owner) default
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@inventory.com',
            'password' => bcrypt('password123'),
            'status' => true,
            'last_login' => now(),
        ]);

        $admin->assignRole('owner');
    }
}
