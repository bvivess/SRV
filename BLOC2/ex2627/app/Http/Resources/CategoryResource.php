<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;

class CategoryResource extends JsonResource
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
            'nom' => $this->name,
            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),

            // Datos de la tabla pivot
            'pivot' => [
                'description' => $this->pivot?->description,
                'status' => $this->pivot?->status,
                'priority' => $this->pivot?->priority,
            ],
        ];
    }
}
