<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CommentResource;
class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'partit' => $this->teamHome->name . ' vs ' . $this->teamAway->name,
            'resultat' => $this->goals_home . ' - ' . $this->goals_away,
            'data' => $this->day,
            'hora' => $this->hour,
            'mitjana' => $this->countScore === 0 ? null : round($this->totalScore / $this->countScore,2),
            // 'equip_local' => new TeamResource($this->whenLoaded('teamHome')), 
            // 'equip_visitant' => new TeamResource($this->whenLoaded('teamAway')), 
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
