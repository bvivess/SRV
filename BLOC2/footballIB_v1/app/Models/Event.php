<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Team;
use App\Models\Player;
use App\Models\Referee;
use App\Models\Comment;
use App\Models\MatchDay;

class Event extends Model
{
    protected $fillable = ['day', 'hour', 'matchday_id', 'team_id_home', 'team_id_away', 'goals_home', 'goals_away'];

    protected $hidden = ['id'];

    function homeTeam()
    {
        return $this->belongsTo(Team::class, 'team_id_home');
    }

    function awayTeam()
    {
        return $this->belongsTo(Team::class, 'team_id_away');
    }

    function players()
    {
        return $this->belongsToMany(Player::class)->withPivot('created_at', 'updated_at');;
    }

    function referees()
    {
        return $this->belongsToMany(Referee::class)->withPivot('created_at', 'updated_at');;
    }
    
    function comments()
    {
        return $this->hasMany(Comment::class);
    }

    function matchDay()
    {
        return $this->belongsTo(MatchDay::class);
    }
}
