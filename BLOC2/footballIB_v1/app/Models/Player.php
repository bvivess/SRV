<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Person;
use App\Models\Team;
use App\Models\Event;

class Player extends Model
{
    protected $fillable = ['person_id', 'team_id', 'shirt_number', 'nickname'];

    protected $hidden = ['id'];

    use HasFactory;

    function person()
    {
        return $this->belongsTo(Person::class);
    }

    function team()
    {
        return $this->belongsTo(Team::class);
    }

    function events()
    {
        return $this->belongsToMany(Event::class)->withPivot('created_at', 'updated_at');;
    }

}
