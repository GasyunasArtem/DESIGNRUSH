<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Provider extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'logo',
        'phone',
        'email',
        'website',
        'address',
        'category_id',
        'is_active',
    ];
    
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'email' => 'string',
        'website' => 'string',
        'phone' => 'string',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeWithCategory($query)
    {
        return $query->with('category');
    }
    
    public function getEmailAttribute($value): ?string
    {
        return $value ? filter_var($value, FILTER_SANITIZE_EMAIL) : null;
    }
    
    public function getWebsiteAttribute($value): ?string
    {
        if (!$value) return null;
        
        return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
    }
}
