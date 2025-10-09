<?php

namespace Modules\Actors\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Actors\Models\Actor;
use Illuminate\Support\Str;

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



        $functions = ['chauffeur', 'coursier'];

        for ($i = 2; $i <= 11; $i++) {
            // Création de l'utilisateur
            $user = User::create([
                'username' => 'actor' . $i,
                'password' => 'password',
            ]);

            $user->assignRole('actor');

            // Création de l'acteur associé
            Actor::create([
                'user_id' => $user->id,
                'first_name' => 'Actor' . $i,
                'last_name' => 'Lastname' . $i,
                'email' => 'actor' . $i . '@email.com',
                'phone' => '65689745' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'function' => $functions[array_rand($functions)],
                'slug' => 'actor' . $i . '-' . Str::random(5),
                'email_verified_at' => now(),
            ]);
        }
        // $this->call([]);
    }
}
