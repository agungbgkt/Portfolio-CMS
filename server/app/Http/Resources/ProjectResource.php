<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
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
            'slug' => $this->slug,
            'summary' => $this->summary,
            'description' => $this->description,
            'thumbnail_url' => $this->thumbnail_url,
            'github_url' => $this->github_url,
            'demo_url' => $this->demo_url,
            'is_featured' => $this->is_featured,
            'views_count' => $this->views_count,
            'completed_at' => $this->completed_at,
            'technologies' => $this->whenLoaded('technologies', function(){
                return $this->technologies->map(fn($tech) => [
                    'id' => $tech->id,
                    'name' => $tech->name,
                    'slug'=> $tech->slug,
                ]);
            }),
            'images' => $this->whenLoaded('images', function(){
                return $this->images->map(fn($img) => [
                    'id' => $img->id,
                    'image_url' => $img->image_url,
                    'caption' => $img->caption,
                    'sort_order' => $img->sort_order,
                ]);
            }),
        ];
    }
}
