<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create sample users with different roles
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'balance' => 0.00,
        ]);

        User::create([
            'name' => 'Employee User',
            'email' => 'employee@example.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'balance' => 0.00,
        ]);

        User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'balance' => 100.00, // Initial balance for customer
        ]);

        // Create sample products
        Product::create([
            'name' => 'Sample Product 1',
            'price' => 29.99,
            'description' => 'This is a sample product for testing',
            'quantity' => 10,
        ]);

        Product::create([
            'name' => 'Sample Product 2',
            'price' => 49.99,
            'description' => 'This is another sample product for testing',
            'quantity' => 5,
        ]);
    }
}