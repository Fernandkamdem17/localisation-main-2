<?php

namespace Modules\Customers\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Customers\Models\Customer;

class CustomersDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //User1 & Client 1
        $user1 = User::create([
            'username' => 'client1',
            'password' => 'password',
        ]);

        Customer::create([
            'user_id' => $user1->id,
            'first_name' => 'client1',
            'last_name' => 'client1',
            'email' => 'client1@email.com',
            'phone' => '656723170',
            'gps_coordinates' => json_encode([
                'latitude' => 3.848,
                'longitude' => 11.502
            ]),
            'account_balance' => 50000,
            'slug' => 'client1-client1',
            'email_verified_at' => now()
        ]);

        $user1->assignRole('customer');

        //User2 & Client 2
        $user2 = User::create([
            'username' => 'client2',
            'password' => 'password',
        ]);

        Customer::create([
            'user_id' => $user2->id,
            'first_name' => 'client2',
            'last_name' => 'client2',
            'email' => 'client2@email.com',
            'phone' => '656723270',
            'gps_coordinates' => json_encode([
                'latitude' => 3.848,
                'longitude' => 22.502
            ]),
            'account_balance' => 50000,
            'slug' => 'client2-client2',
            'email_verified_at' => now()
        ]);

        $user2->assignRole('customer');


        //User3 & Client 3
        $user3 = User::create([
            'username' => 'client3',
            'password' => 'password',
        ]);

        Customer::create([
            'user_id' => $user3->id,
            'first_name' => 'client3',
            'last_name' => 'client3',
            'email' => 'client3@email.com',
            'phone' => '656733370',
            'gps_coordinates' => json_encode([
                'latitude' => 3.848,
                'longitude' => 33.503
            ]),
            'account_balance' => 50000,
            'slug' => 'client3-client3',
            'email_verified_at' => now()
        ]);

        $user3->assignRole('customer');
    }
}
