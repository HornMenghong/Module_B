<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => [
                'en' => $this->name_en,
                'fr' => $this->name_fr,
            ],
            'description' => [
                'en' => $this->description_en,
                'fr' => $this->description_fr,
            ],
            'gtin' => $this->gtin,
            'brand' => $this->brand,
            'category' => $this->category?->name ?? '',
            'countryOfOrigin' => $this->country_of_origin,
            'weight' => [
                'gross' => $this->gross_weight,
                'net' => $this->net_weight,
                'unit' => $this->weight_unit,
            ],
            'company' => $this->company?->toApiArray() ?? null,
        ];
    }
}
