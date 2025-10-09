<?php

namespace Modules\Customers\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Customers\Models\Customer;
use Illuminate\Support\Str;

class CustomersDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {

        for ($i = 1; $i <= 10; $i++) {
            // Création de l'utilisateur
            $user = User::create([
                'username' => 'client' . $i,
                'password' => 'password',
            ]);

            $user->assignRole('customer');

            // Création du client associé
            Customer::create([
                'user_id' => $user->id,
                'first_name' => 'Client' . $i,
                'last_name' => 'Lastname' . $i,
                'email' => 'client' . $i . '@email.com',
                'phone' => '6567232' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'gps_coordinates' => json_encode([
                    'latitude' => round(mt_rand(54800000, 54900000) / 10000000, 7),
                    'longitude' => round(mt_rand(104200000, 104300000) / 10000000, 7),
                ]),
                'account_balance' => rand(1000, 100000),
                'slug' => 'client' . $i . '-' . Str::random(5),
                'email_verified_at' => now(),
            ]);
        }
    }
}
