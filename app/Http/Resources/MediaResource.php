<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'type'        => $this->type,
            'genre'       => $this->genre,
            'total_parts' => $this->total_parts,
            'status'      => $this->status,
            'description' => $this->description,
            // Relasi hanya muncul jika sudah di-load (eager loading).
            'users'       => UserResource::collection($this->whenLoaded('users')),
            'users_count' => $this->whenCounted('users'),
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
