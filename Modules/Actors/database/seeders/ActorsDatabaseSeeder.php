<?php

namespace Modules\Actors\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Actors\Models\Actor;

class ActorsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        /** Acteur 1 & User1 **/

        $user1 = User::create(
            [
                'username' => 'actor1',
                'password' => 'password'
            ]
        );
        $user1->assignRole('admin');

        Actor::create(
            [
                'user_id' => $user1->id,
                'first_name' => 'actor1',
                'last_name' => 'actor1',
                'email' => 'actor1@email.com',
                'phone' => '6568974520',
                'function' => 'chauffeur',
                'slug' => 'actor1-63256',
                'email_verified_at' => now()
            ]
        );





        /** Acteur 2 & User2 **/
        $user2 = User::create(
            [
                'username' => 'actor2',
                'password' => 'password'
            ]
        );
        $user2->assignRole('actor');

        Actor::create(
            [
                'user_id' => $user2->id,
                'first_name' => 'actor2',
                'last_name' => 'actor2',
                'email' => 'actor2@email.com',
                'phone' => '6568974520',
                'function' => 'coursier',
                'slug' => 'actor2-63256',
                'email_verified_at' => now()
            ]
        );
        // $this->call([]);
    }
}
