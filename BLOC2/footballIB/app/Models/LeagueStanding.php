<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeagueStanding extends Model
{
    protected $table = 'league_standings';

    protected $fillable = [
        'team_id',
        'points',
        'goals_scored',
        'goals_against',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
