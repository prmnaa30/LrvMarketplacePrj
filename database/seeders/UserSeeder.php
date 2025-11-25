<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::factory()->create([
            'name' => 'Admin Gwe'
        ]);

        User::factory()->create([
            'email' => 'emailAdmin@gmail.com',
            'userable_id' => $admin->id,
            'userable_type' => Admin::class,
        ]);

        Vendor::factory()->count(10)->create()->each(function ($vendor) {
            User::factory()->create([
                'email' => fake()->unique()->safeEmail(),
                'userable_id' => $vendor->id,
                'userable_type' => Vendor::class,
            ]);
        });

        Customer::factory()->count(100)->create()->each(function ($customer) {
            User::factory()->create([
                'email' => fake()->unique()->safeEmail(),
                'userable_id' => $customer->id,
                'userable_type' => Customer::class,
            ]);
        });
    }
}
