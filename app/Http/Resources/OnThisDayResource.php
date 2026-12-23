<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OnThisDayResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'image' => $this->image,
            'template_title' => $this->template_title,
            'event_date' => $this->event_date?->format('Y-m-d'),
            'description' => $this->description,
        ];
    }
}
