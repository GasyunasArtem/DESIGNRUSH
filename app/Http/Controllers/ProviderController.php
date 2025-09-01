<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProviderIndexRequest;
use App\Models\Provider;
use App\Services\ProviderService;
use App\Exceptions\ProviderNotFoundException;
use Illuminate\Support\Facades\Gate;

class ProviderController extends Controller
{
    protected ProviderService $providerService;

    public function __construct(ProviderService $providerService)
    {
        $this->providerService = $providerService;
    }

    public function index(ProviderIndexRequest $request)
    {
        $categorySlug = $request->validated('category');
        
        $providers = $this->providerService->getProvidersByCategory($categorySlug);
        $categories = $this->providerService->getAllCategories();
        
        $selectedCategory = null;
        if ($categorySlug) {
            $selectedCategory = $categories->firstWhere('slug', $categorySlug);
        }
        
        return view('providers.index', compact('providers', 'categories', 'selectedCategory'));
    }
    
    public function show(Provider $provider)
    {
        if (!$provider->is_active) {
            throw new ProviderNotFoundException();
        }
        
        if (Gate::denies('view', $provider)) {
            abort(403);
        }
        
        $provider = $this->providerService->getProviderDetails($provider);
        
        return view('providers.show', compact('provider'));
    }
}
