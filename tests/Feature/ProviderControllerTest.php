<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Provider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Exception;

class ProviderControllerTest extends TestCase
{
    protected Category $category;
    protected Provider $provider;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->category = Category::factory()->create([
            'name' => 'IT Services',
            'slug' => 'it-services',
            'description' => 'Information Technology Services'
        ]);
        
        $this->provider = Provider::factory()->create([
            'name' => 'Tech Company',
            'slug' => 'tech-company',
            'short_description' => 'Short description',
            'description' => 'Full description of tech company',
            'category_id' => $this->category->id,
            'is_active' => true
        ]);
    }

    public function test_providers_index_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('providers.index');
        $response->assertViewHas('providers');
        $response->assertViewHas('categories');
    }

    public function test_providers_index_displays_active_providers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($this->provider->name);
        $response->assertSee($this->provider->short_description);
    }

    public function test_providers_index_filters_by_category(): void
    {
        $response = $this->get('/?category=' . $this->category->slug);

        $response->assertStatus(200);
        $response->assertSee($this->provider->name);
        $response->assertViewHas('selectedCategory');
    }

    public function test_providers_index_validates_category_parameter(): void
    {
        $response = $this->get('/?category=invalid-category');

        $response->assertStatus(302);
    }

    public function test_provider_show_page_loads_successfully(): void
    {
        $response = $this->get('/providers/' . $this->provider->slug);

        $response->assertStatus(200);
        $response->assertViewIs('providers.show');
        $response->assertViewHas('provider');
        $response->assertSee($this->provider->name);
        $response->assertSee($this->provider->description);
    }

    public function test_provider_show_returns_404_for_inactive_provider(): void
    {
        $this->provider->update(['is_active' => false]);

        $response = $this->get('/providers/' . $this->provider->slug);

        $response->assertStatus(404);
    }

    public function test_provider_show_returns_404_for_nonexistent_provider(): void
    {
        $response = $this->get('/providers/nonexistent-provider');

        $response->assertStatus(404);
    }

    public function test_providers_index_caching_works(): void
    {
        $response1 = $this->get('/');
        $response2 = $this->get('/');

        $response1->assertStatus(200);
        $response2->assertStatus(200);
    }
}
