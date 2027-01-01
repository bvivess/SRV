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
        $pas = 0;
        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "events.json");
        $events = json_decode($jsonData, true);
        try {
            foreach ($events as $event) {
                $pas = 1;
                $newMatchday = Matchday::firstOrCreate([
                                    'day_of_reference' => $event['day_of_reference'],
                                ]);
                $pas = 2;
                $teamIdHome = Team::where('name', $event['team_name_home'])->value('id');
                $teamIdAway = Team::where('name', $event['team_name_away'])->value('id');
                $pas = 3;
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
                $pas = 4;
                $newEvent->referees()->attach(Referee::inRandomOrder()->first()->id);  // Inserta a la taula pivot

                $pas = 5;
                // Assignar jugadors a l'esdeveniment
                $playersHomeIds = Player::where('team_id', $teamIdHome)->pluck('id'); 
                $playersAwayIds = Player::where('team_id', $teamIdAway)->pluck('id');
                $newEvent->players()->attach($playersHomeIds);  // Inserta a la taula pivot
                $newEvent->players()->attach($playersAwayIds);  // Inserta a la taula pivot

            }
        } catch (\Exception $e) {
            \Log::error('Error en el seeder de events: ' . $pas . ' - ' . $e->getMessage());
        }
    }
}
