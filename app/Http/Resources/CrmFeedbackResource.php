<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CrmFeedbackResource extends JsonResource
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
            'name' => $this->name,
            'city' => $this->city,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
            'image' => $this->image,
            'pdf' => $this->pdf,
            'site' => $this->site,
            'prompt' => $this->prompt,
            'source' => $this->source,
        ];
    }
}
