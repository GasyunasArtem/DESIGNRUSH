<?php

namespace App\Services;

use App\Models\Provider;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;

class ProviderService
{
    protected const CACHE_TTL = 3600;
    protected const CACHE_KEYS = [
        'providers' => 'providers_',
        'categories' => 'categories_all',
        'provider' => 'provider_'
    ];

    public function getProvidersByCategory(?string $categorySlug = null): Collection
    {
        $cacheKey = self::CACHE_KEYS['providers'] . ($categorySlug ?? 'all');
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($categorySlug) {
            $query = Provider::select(['id', 'name', 'slug', 'short_description', 'logo', 'category_id'])
                ->with(['category:id,name,slug'])
                ->active();
            
            if ($categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            }
            
            return $query->orderBy('name')->get();
        });
    }

    public function getAllCategories(): Collection
    {
        return Cache::remember(self::CACHE_KEYS['categories'], self::CACHE_TTL, function () {
            return Category::select(['id', 'name', 'slug', 'description'])
                ->orderBy('name')
                ->get();
        });
    }

    public function getProviderDetails(Provider $provider): Provider
    {
        $cacheKey = self::CACHE_KEYS['provider'] . $provider->id;
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($provider) {
            return $provider->load('category');
        });
    }

    public function invalidateProviderCache(?int $providerId = null): void
    {
        if ($providerId) {
            Cache::forget(self::CACHE_KEYS['provider'] . $providerId);
        }
        
        $this->invalidateProvidersCache();
    }

    public function invalidateProvidersCache(): void
    {
        $cacheKeys = [self::CACHE_KEYS['providers'] . 'all'];
        $categories = Category::pluck('slug');
        
        foreach ($categories as $slug) {
            $cacheKeys[] = self::CACHE_KEYS['providers'] . $slug;
        }
        
        Cache::forgetMultiple($cacheKeys);
    }

    public function invalidateCategoryCache(): void
    {
        Cache::forget(self::CACHE_KEYS['categories']);
        $this->invalidateProvidersCache();
    }
}
