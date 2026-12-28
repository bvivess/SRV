<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class MatchDay extends Model
{
    protected $table = 'matchdays';

    protected $fillable = ['day_of_reference'];

    protected $hidden = ['id'];

    function events()
    {
        return $this->hasMany(Event::class);
    }

}
