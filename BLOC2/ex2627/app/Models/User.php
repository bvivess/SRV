<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Role;
use App\Models\Category;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;                                 // AFEGIR IMPORTANT !!!!!

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;                     // AFEGIR IMPORTANT !!!

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'dni',
        'phone',
        'email_verified_at',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
        'password',
        'remember_token',
    ];

    public function firstName(): Attribute
    {
        return Attribute::make(
            get: function ($value) { return ucfirst($value); }, // Torna el títol amb la primera en maiúscules
            set: function ($value) { return strtoupper($value); }  // Guarda el títol en minúscules
        );
    }

    public function lastName(): Attribute
    {
        return Attribute::make(
            get: function ($value) { return ucfirst($value); }, // Torna el títol amb la primera en maiúscules
            set: function ($value) { return strtoupper($value); }  // Guarda el títol en minúscules
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relacions entre taules:
    public function role()
    {
        return $this->belongsTo(Role::class);  // N:1
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withPivot('description', 'status', 'priority')
                                                    ->withTimestamps();  // N:M
    }

    // Mètodes per comprovar rols
    public function isAdmin(): bool
    {
        return $this->role_id == Role::where('name', 'admin')->first()->id;
    }

}