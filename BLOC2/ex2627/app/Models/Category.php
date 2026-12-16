<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    protected $guarded = [
        'id'
    ];
    
    // Relacions entre taules:
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('description', 'status', 'priority')
                                                ->withTimestamps();  // N:M
    }
}
