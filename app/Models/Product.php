<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'gtin', 'name_en', 'name_fr', 'description_en', 'description_fr', 'brand',
        'category_id', 'company_id', 'country_of_origin', 'gross_weight', 'net_weight',
        'weight_unit', 'image_path', 'is_hidden'
    ];

    protected $casts = [
        'gross_weight' => 'float',
        'net_weight' => 'float',
        'is_hidden' => 'boolean'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeVisible($query)
    {   
        return $query->where('is_hidden', false);
    }

    public function scopeCompanyVisible($query)
    {
        return $query->where('is_hidden', false)
                     ->whereHas('Company', fn($c) => $c->where('is_active', true));
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::url($this->image_path);
        }
        return asset('images/placeholder.png');
    }

    public function toApiArray(): array
    {
        return [
            'name' => [
                "en" => $this->name_en,
                "fr" => $this->name_fr
            ],
            'description' => [
                "en" => $this->description_en,
                "fr" => $this->description_fr,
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
