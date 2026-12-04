<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // Akun admin ini hanya untuk development: ganti password-nya sebelum rilis/UAT.
    public function run(): void
    {
        // Create or update default admin account
        User::updateOrCreate(
            ['email' => 'admin@sissycookies.test'],
            [
                'name'     => 'Admin Sissy Cookies',
                'phone'    => '081200000000',
                'address'  => 'Jl. Garuda Kencana 3, Kencana Loka, Tangerang Selatan',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
            ]
        );

        $this->call(ProductSeeder::class);   // data contoh katalog (modul 5.1.2)
        $this->call(BillingDemoSeeder::class); // data contoh tagihan & transaksi (modul 5.2.2)
    }
}
