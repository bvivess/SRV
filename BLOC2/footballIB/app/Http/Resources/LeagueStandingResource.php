<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeagueStandingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [  
            'identificador' => $this->id,
            'nom' => $this->team->name,
            'punts' => $this->points,
            'diferencia_de_gols' => $this->goals_scored - $this->goals_against,
            'gols_a_favor' => $this->goals_scored,
            'gols_en_contra' => $this->goals_against,

        ];  
    }
}
