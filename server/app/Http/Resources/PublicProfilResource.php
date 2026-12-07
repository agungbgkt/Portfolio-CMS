<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicProfilResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'full_name' => $this->full_name,
            'headline' => $this->headline,
            'short_bio' => $this->short_bio,
            'about_description' => $this->about_description,
            'avatar_url' => $this->avatar_url,
            'resume_url' => $this->resume_url,
            'email_public' => $this->email_public,
            'phone' => $this->phone,
            'location' => $this->location,
            'social_links' => $this->social_links ?? [],
            'years_of_experience' => $this->years_of_experience,
        ];
    }
}
