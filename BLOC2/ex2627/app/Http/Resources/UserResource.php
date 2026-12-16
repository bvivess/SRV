<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoryResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
{
        return [
            'identificador' => $this->id,
            'nom' => $this->last_name . ' ' . $this->first_name,
            'email' => $this->email,
            'role' => $this->role->name,

            'categories' => CategoryResource::collection(
                $this->whenLoaded('categories')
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
