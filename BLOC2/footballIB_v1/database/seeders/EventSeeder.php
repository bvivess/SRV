<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matchday;
use App\Models\Event;
use App\Models\Team;
use App\Models\Player;
use App\Models\Referee;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "events.json");
        $events = json_decode($jsonData, true);
        $teams = Team::all()->keyBy('name')->toArray(); // Crea un array associatiu [ 'name' => Team ]

        try {
            foreach ($events as $event) {
                $newMatchday = Matchday::firstOrCreate([
                                    'day_of_reference' => $event['day_of_reference'],
                                ]);
                $teamIdHome = $teams[$event['team_name_home']]->id;
                $teamIdAway = $teams[$event['team_name_away']]->id;
                $newEvent = Event::create([
                            'matchday_id' => $newMatchday->id,
                            'team_id_home' => $teamIdHome,
                            'team_id_away' => $teamIdAway,
                            'goals_home' => $event['goals_home'],
                            'goals_away' => $event['goals_away'],
                            'day' => $event['day'],
                            'hour' => $event['hour'],
                        ]);
                
                // Assignar un àrbitre aleatori a l'esdeveniment
                $newEvent->referees()->attach(Referee::inRandomOrder()->firstOrFail()->id);  // Inserta a la taula pivot

                // Assignar jugadors a l'esdeveniment
                $playersHomeIds = Player::where('team_id', $teamIdHome)->pluck('id'); 
                $playersAwayIds = Player::where('team_id', $teamIdAway)->pluck('id');
                $newEvent->players()->attach($playersHomeIds);  // Inserta a la taula pivot
                $newEvent->players()->attach($playersAwayIds);  // Inserta a la taula pivot

            }
        } catch (\Exception $e) {
            \Log::error('Error en el seeder de events: ' . $e->getMessage());
        }
    }
}
