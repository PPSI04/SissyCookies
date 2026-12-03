<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal untuk pengembangan lokal.
     * Akun admin ini hanya untuk development.
     * Ganti password sebelum rilis/UAT.
     */
    public function run(): void
    {
        // Create or update default admin account
        User::updateOrCreate(
            ['email' => 'admin@sissycookies.test'],
            [
                'name'     => 'Admin Sissy Cookies',
                'phone'    => '081200000000',
                'address'  => 'Jl. xx, xxx',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
            ]
        );

        // Seed sample product catalog
        $this->call(ProductSeeder::class);
    }
}
