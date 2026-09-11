<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'number', 'address', 'is_active',
        'owner_name', 'owner_number', 'owner_email',
        'contact_name', 'contact_number', 'contact_email'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function visibleProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function toApiArray(): array
    {
        return [
            'companyName'      => $this->name,
            'companyAddress'   => $this->address,
            'companyTelephone' => $this->telephone,
            'companyEmail'     => $this->email,
            'owner' => [
                'name'         => $this->owner_name,
                'mobileNumber' => $this->owner_mobile,
                'email'        => $this->owner_email,
            ],
            'contact' => [
                'name'         => $this->contact_name,
                'mobileNumber' => $this->contact_mobile,
                'email'        => $this->contact_email,
            ],
        ];
    }
}
