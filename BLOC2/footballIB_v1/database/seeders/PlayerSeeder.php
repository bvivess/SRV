<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stadium;
use App\Models\Country;
use App\Models\Location;
use App\Models\Team;
use App\Models\Person;
use App\Models\Player;

class PlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "players.json");
        $stadiums = json_decode($jsonData, true);
        $countries = Country::all()->keyBy('name')->toArray(); // Crea un array associatiu [ 'name' => Country ]
        $locations = Location::all()->keyBy('name')->toArray(); // Crea un array associatiu [ 'name' => Location ]
        
        try {
            foreach ($stadiums['stadiums'] as $stadium) {
                // 'Stadiums'
                $newStadium = Stadium::create([
                                            'name' => $stadium['name'],
                                            'address' => $stadium['address'],
                                            'location_id' => Location::where('name',$stadium['location'])->value('id'),
                                        ]);

                // 'Teams'
                foreach ($stadium['teams'] as $team) {
                    $newTeam = Team::create([
                                        'name' => $team['name'],
                                        'stadium_id' => $newStadium->id,
                                    ]);
                    // 'Players'
                    foreach ($team['players'] as $player) {
                        $newPerson = Person::create([
                                                    'first_name' => $player['first_name'],
                                                    'last_name' => $player['last_name'],
                                                    'country_id' => Country::where('name',$player['country'])->value('id'),
                                                ]);
                        /*
                        Player::create([
                            'nickname' => $player['nickname'],
                            'shirt_number' => $player['shirt_number'],
                            'team_id' => $newTeam->id,
                            'person_id' => $newPerson->id,
                        ]);*/
                        
                        $newPerson->player()->create([
                            'nickname' => $player['nickname'],
                            'shirt_number' => $player['shirt_number'],
                            'team_id' => $newTeam->id,
                        ]);
                        
                    }
                    
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error en el seeder de players: ' . $e->getMessage());
        }
    }
}



