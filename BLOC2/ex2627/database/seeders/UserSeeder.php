<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtenir l'ID del rol de visitant
        $visitantRoleId = Role::where('name', 'visitant')->value('id');

        // Usuari d'inici
        $user = User::create([
            'first_name'      => 'admin',
            'last_name'  => 'admin',
            'dni'       => '00000000A',
            'email'     => 'admin@abc.com',
            'email_verified_at' => now(),
            'phone'     => '971123456',
            'password'  => Hash::make('12345678'),
            'role_id'   => Role::where('name', 'admin')->value('id'),
        ]);

        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "ex2627.json");
        $usuaris = json_decode($jsonData, true);
        try {
            // users
            foreach ($usuaris['usuaris']['usuari'] as $usuari) {
                $newUser = User::create([
                                'first_name' => $usuari['first_name'],
                                'last_name'  => $usuari['last_name'],
                                'dni'        => $usuari['dni'],
                                'email'      => $usuari['email'],
                                'email_verified_at' => now(),
                                'phone'      => $usuari['phone'],
                                'password'   => Hash::make($usuari['password']),
                                'role_id'    => $visitantRoleId,
                            ]);
                
                // 'Incidents'
                foreach ($usuari['incidents'] as $incident) {
                    $newCategory = Category::firstOrCreate(['name' => $incident['category']]);

                    $newUser->categories()->attach($newCategory->id, ['description' => $incident['description'],
                                                                      'priority' => $incident['priority'],
                                                                     ]);
                }
            }
        } catch (\Exception $e) {
            echo "Error al crear usuaris: " . $e->getMessage();
        } 
    }
}
