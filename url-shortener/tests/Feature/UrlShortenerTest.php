<?php

namespace Tests\Feature;

use App\Models\Url;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlShortenerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_url_shortening_creates_new_record(): void
    {
        $longUrl = 'https://example.com';
        
        $response = $this->post('/shorten', [
            'long_url' => $longUrl
        ]);
        
        $this->assertDatabaseHas('urls', [
            'long_url' => $longUrl
        ]);
        
        $response->assertRedirect('/');
        $response->assertSessionHas('shortUrl');
    }

    public function test_duplicate_url_returns_existing_short_code(): void
    {
        $longUrl = 'https://example.com';
        
        // Create first URL using factory
        $url = Url::factory()->create([
            'long_url' => $longUrl,
        ]);
        
        // Try to shorten the same URL again
        $response = $this->post('/shorten', [
            'long_url' => $longUrl
        ]);
        
        // Should not create a new record
        $this->assertEquals(1, Url::where('long_url', $longUrl)->count());
        
        $response->assertRedirect('/');
        $response->assertSessionHas('shortUrl');
    }

    public function test_redirection_increments_click_counter(): void
    {
        $url = Url::factory()->create([
            'long_url' => 'https://example.com',
            'clicks' => 0
        ]);
        
        $response = $this->get("/{$url->short_code}");
        
        $response->assertRedirect('https://example.com');
        
        $url->refresh();
        $this->assertEquals(1, $url->clicks);
    }

    public function test_invalid_short_code_returns_404(): void
    {
        $response = $this->get('/nonexistent');
        $response->assertStatus(404);
    }

    public function test_admin_can_view_dashboard(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_admin_can_view_all_urls(): void
    {
        $user = User::factory()->create();
        
        Url::factory()->create([
            'long_url' => 'https://example.com',
            'clicks' => 5
        ]);
        
        $response = $this->actingAs($user)->get('/admin/urls');
        $response->assertStatus(200);
    }

    public function test_admin_can_delete_url(): void
    {
        $user = User::factory()->create();
        
        $url = Url::factory()->create([
            'long_url' => 'https://example.com',
            'clicks' => 0
        ]);
        
        $response = $this->actingAs($user)->delete("/admin/urls/{$url->id}");
        
        $this->assertDatabaseMissing('urls', ['id' => $url->id]);
        $response->assertRedirect('/admin/urls');
    }
}
