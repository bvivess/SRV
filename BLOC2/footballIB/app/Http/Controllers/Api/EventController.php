<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use App\Models\Team;
use App\Models\Matchday;
use App\Models\Player;
use App\Models\Referee;
use App\Http\Resources\EventResource;
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LeagueStanding;  
use App\Http\Resources\LeagueStandingResource;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $name)
    {
       // SELECCIÓ DE LES DADES
        $teamId = Team::where('name', $name)->value('id');  // Selecció de l'id de l'equip
        $events = Event::with('teamHome','teamAway','comments','comments.images')
                        ->where('team_id_home', $teamId)
                        ->orWhere('team_id_away', $teamId)
                        ->get();

        // SELECCIÓ DEL FORMAT DE LA RESPOSTA
        //return response()->json($events);
        return (EventResource::collection($events))->additional(['meta' => 'Events mostrats correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $teams)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // CREACIÓ DE LA JORNADA
            $matchday = Matchday::firstOrCreate([
                            'day_of_reference' => $request->reference
                        ]);

            // RECORREM ELS PARTITS DEL JSON
            foreach ($request->events as $event) {
                // Obtenim els identificadors dels equips
                $teamIdHome = Team::where('name', $event['team_name_home'])->value('id');
                $teamIdAway = Team::where('name', $event['team_name_away'])->value('id');

                // CREACIÓ DE L'ESDEVENIMENT
                $newEvent = Event::create([
                                'matchday_id' => $matchday->id,
                                'team_id_home' => $teamIdHome,
                                'team_id_away' => $teamIdAway,
                                'goals_home' => $event['goals_home'],
                                'goals_away' => $event['goals_away'],
                                'day' => $event['day'],
                                'hour' => $event['hour'],
                            ]);

                // ASSIGNACIÓ DE L'ÀRBITRE
                $refereeId = Referee::where('shirt_number', $event['referee'])->value('id');
                $newEvent->referees()->attach($refereeId); 

                // ASSIGNACIÓ DELS JUGADORS
                $playersHomeIds = Player::where('team_id', $teamIdHome)->pluck('id');
                $newEvent->players()->attach($playersHomeIds);

                $playersAwayIds = Player::where('team_id', $teamIdAway)->pluck('id');
                $newEvent->players()->attach($playersAwayIds);
            }

            DB::commit();

            // RESPOSTA
            return response()->json([
                'meta' => 'Events creats correctament',
                'matchday_id' => $matchday->id,
                'events_created' => count($request->events)
            ], 201);
        } catch (\Exception $e) {
            // En cas d'error, retornem un missatge d'error
            DB::rollBack();
            return response()->json([
                'meta' => 'Error en la creació dels events: ' . $teamIdHome . ' vs ' . $teamIdAway,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $teams)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $teams)
    {
        // 
    }

    public function standings()
    {
        // Existeix el trigger, no s'empra 'calculateStandings()'
        // $standings = $this->calculateStandings();  

        // Es mostra la classificació ordenada per punts, diferència de gols, gols a favor i gols en contra
        $standings = LeagueStanding::with('team')
                        ->orderByDesc('points')
                        ->orderByRaw('(goals_scored - goals_against) DESC')
                        ->orderByDesc('goals_scored')
                        ->orderByDesc('goals_against')
                        ->get();

        return LeagueStandingResource::collection($standings)->additional(['meta' => 'Classificació calculada correctament']);
    }

    /**
     * Calcula la classificació de la lliga a partir dels esdeveniments registrats.
     * L'alternativa és utilitzar un trigger a la base de dades per actualitzar la classificació automàticament després de cada inserció d'esdeveniment.
     */
    private function calculateStandings()
    {
        try {
            DB::beginTransaction();

            // Buida la taula temporal
            LeagueStanding::delete()->where('user_id', auth()->id());   // en comptes de 'leagueStanding::truncate();'

            // Processar tots els partits i actualitzar la classificació
            $events = Event::all();

            foreach ($events as $event) {
                // Es crea l'equip local i visitant si no existeix a la taula temporal
                $newStandingTeamHome = leagueStanding::firstOrCreate(['team_id' => $event->team_id_home]);
                $newStandingTeamAway = leagueStanding::firstOrCreate(['team_id' => $event->team_id_away]);

                // S'actualitzen els punts de cada equip segons el resultat del partit
                if ($event->goals_home > $event->goals_away) {
                    $newStandingTeamHome->increment('points', 3);
                } elseif ($event->goals_home < $event->goals_away) {
                    $newStandingTeamAway->increment('points', 3);
                } else {
                    $newStandingTeamHome->increment('points', 1);
                    $newStandingTeamAway->increment('points', 1);
                }

                // S'actualitzen els gols a favor i en contra de cada equip
                $newStandingTeamHome->increment('goals_scored', $event->goals_home);
                $newStandingTeamHome->increment('goals_against', $event->goals_away);

                $newStandingTeamAway->increment('goals_scored', $event->goals_away);
                $newStandingTeamAway->increment('goals_against', $event->goals_home);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }        
    }
}
