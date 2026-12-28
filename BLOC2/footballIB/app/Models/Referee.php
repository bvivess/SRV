<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Person;
use App\Models\Event;

class Referee extends Model
{
    protected $fillable = ['person_id', 'shirt_number'];

    protected $hidden = ['id'];

    use HasFactory;

    function person()
    {
        return $this->belongsTo(Person::class);
    }

    function events()
    {
        return $this->belongsToMany(Event::class)->withPivot('created_at', 'updated_at');;
    }

}
