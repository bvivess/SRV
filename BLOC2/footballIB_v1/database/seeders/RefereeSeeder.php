<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\Referee;
use App\Models\Country;

class RefereeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "referees.json");
        $referees = json_decode($jsonData, true);
        $countries = Country::all()->keyBy('name')->toArray(); // Crea un array associatiu [ 'name' => Country ]

        try {
            foreach ($referees as $referee) {
                $newPerson = Person::create([
                                        'first_name' => $referee['first_name'],
                                        'last_name' => $referee['last_name'],
                                        'country_id' => $countries[$referee['country']]->id,
                                    ]);
                Referee::create([
                            'person_id' => $newPerson->id,
                            'shirt_number' => $referee['shirt_number'],
                        ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error en el seeder de referees: ' . $e->getMessage());
        }
    }
}
