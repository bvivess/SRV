<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Player;
use App\Models\Event;
use App\Models\Stadium;

class Team extends Model
{
    protected $fillable = ['name', 'stadium_id'];

    protected $hidden = ['id'];

    function players()
    {
        return $this->hasMany(Player::class);
    }

    function eventsHome()
    {
        return $this->hasMany(Event::class, 'home_team_id');
    }

    function eventsAway()
    {
        return $this->hasMany(Event::class, 'away_team_id');
    }

    function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    function leagueStanding()
    {
        return $this->hasOne(leagueStanding::class);
    }
}
