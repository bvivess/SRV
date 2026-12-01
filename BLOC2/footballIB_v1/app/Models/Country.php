<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Person;
use App\Models\Province;

class Country extends Model
{
    protected $fillable = ['name'];

    protected $hidden = ['id'];

    function people()
    {
        return $this->hasMany(Person::class);
    }

    function provinces()
    {
        return $this->hasMany(Province::class);
    }

}
