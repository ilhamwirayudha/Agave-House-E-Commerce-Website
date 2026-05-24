<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // <-- Penting

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat role admin
        Role::create(['name' => 'admin']);

        // Buat role customer
        Role::create(['name' => 'customer']);
    }
}
