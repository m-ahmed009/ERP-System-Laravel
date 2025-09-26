<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $roles = ['admin', 'manager', 'salesperson'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
        ]);
        $admin->assignRole('admin');

        // Create Manager User
        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => bcrypt('manager123'),
        ]);
        $manager->assignRole('manager');

        // Create Salesperson User
        $sales = User::create([
            'name' => 'Salesperson User',
            'email' => 'sales@example.com',
            'password' => bcrypt('sales123'),
        ]);
        $sales->assignRole('salesperson');
    }

}
