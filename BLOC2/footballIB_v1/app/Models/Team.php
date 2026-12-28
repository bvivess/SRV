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

    function homeEvents()
    {
        return $this->hasMany(Event::class, 'team_id_home');
    }

    function awayEvents()
    {
        return $this->hasMany(Event::class, 'team_id_away');
    }

    function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }
}
