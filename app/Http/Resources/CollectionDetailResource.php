<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionDetailResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'coverImage' => $this->cover_image_url,
            'artworks' => ArtworkResource::collection($this->whenLoaded('artworks')),
            'artworks_count' => $this->whenCounted('artworks', $this->artworks_count),
        ];
    }
}
