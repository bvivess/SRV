<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CommentResource;
use App\Http\Resources\EventResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [  
            'identificador' => $this->id,
            'nom' => $this->first_name,
            'llinatge' => $this->last_name,
            'dni' => $this->dni,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'role' => $this->role->name,
            'comments' => CommentResource::collection($this->whenLoaded('comments')),   // 1:N -> cal tornar una col: collection[comments()]
            'events' => EventResource::collection($this->whenLoaded('events')),   // 1:N -> cal tornar una col: collection[comments()]
        ];
    }
}
