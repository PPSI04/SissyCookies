<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@sissycookies.test']);
        $admin->forceFill([
            'name' => 'Admin Sissy Cookies',
            'phone' => '081200000000',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
        ])->save();
    }
}
