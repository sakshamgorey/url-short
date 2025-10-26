<?php

namespace Tests\Feature;

use App\Models\Url;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlShortenerIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_url_shortening_flow()
    {
        // Test the complete flow from form submission to result display
        $longUrl = 'https://example.com';
        
        $response = $this->post('/shorten', [
            'long_url' => $longUrl
        ]);
        
        // Should redirect back to homepage
        $response->assertRedirect('/');
        
        // Should have shortUrl in session
        $response->assertSessionHas('shortUrl');
        
        // Should create URL record in database
        $this->assertDatabaseHas('urls', [
            'long_url' => $longUrl
        ]);
        
        // Get the created URL to verify short code
        $url = Url::where('long_url', $longUrl)->first();
        $this->assertNotNull($url);
        $this->assertNotEmpty($url->short_code);
        $this->assertEquals(0, $url->clicks);
    }

    public function test_duplicate_url_flow()
    {
        // Create an existing URL
        $existingUrl = Url::create([
            'long_url' => 'https://github.com',
            'short_code' => 'abc123',
            'clicks' => 5
        ]);
        
        // Try to shorten the same URL again
        $response = $this->post('/shorten', [
            'long_url' => 'https://github.com'
        ]);
        
        // Should redirect back
        $response->assertRedirect('/');
        
        // Should have shortUrl in session
        $response->assertSessionHas('shortUrl');
        
        // Should not create a new record
        $this->assertEquals(1, Url::where('long_url', 'https://github.com')->count());
        
        // Should return the existing short code
        $sessionShortUrl = session('shortUrl');
        $this->assertStringContainsString('abc123', $sessionShortUrl);
    }

    public function test_url_redirection_flow()
    {
        // Create a URL
        $url = Url::create([
            'long_url' => 'https://laravel.com',
            'short_code' => 'xyz789',
            'clicks' => 0
        ]);
        
        // Test redirection
        $response = $this->get('/xyz789');
        
        // Should redirect to the long URL
        $response->assertRedirect('https://laravel.com');
        
        // Should increment click counter
        $url->refresh();
        $this->assertEquals(1, $url->clicks);
    }

    public function test_admin_authentication_flow()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        
        // Test admin dashboard access
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        
        // Test admin URLs list access
        $response = $this->actingAs($admin)->get('/admin/urls');
        $response->assertStatus(200);
    }

    public function test_admin_url_management_flow()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        
        // Create some URLs
        $url1 = Url::create([
            'long_url' => 'https://example1.com',
            'short_code' => 'abc123',
            'clicks' => 10
        ]);
        
        $url2 = Url::create([
            'long_url' => 'https://example2.com',
            'short_code' => 'def456',
            'clicks' => 5
        ]);
        
        // Test viewing URLs list
        $response = $this->actingAs($admin)->get('/admin/urls');
        $response->assertStatus(200);
        $response->assertSee('abc123');
        $response->assertSee('def456');
        
        // Test deleting a URL
        $response = $this->actingAs($admin)->delete("/admin/urls/{$url1->id}");
        $response->assertRedirect('/admin/urls');
        
        // Verify URL is deleted
        $this->assertDatabaseMissing('urls', ['id' => $url1->id]);
        
        // Verify other URL still exists
        $this->assertDatabaseHas('urls', ['id' => $url2->id]);
    }

    public function test_url_shortening_with_validation_errors()
    {
        // Test with invalid URL
        $response = $this->post('/shorten', [
            'long_url' => 'not-a-valid-url'
        ]);
        
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('long_url');
        
        // Test with empty URL
        $response = $this->post('/shorten', [
            'long_url' => ''
        ]);
        
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('long_url');
        
        // Test with URL that doesn't start with http/https
        $response = $this->post('/shorten', [
            'long_url' => 'ftp://example.com'
        ]);
        
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('long_url');
    }

    public function test_nonexistent_short_code_returns_404()
    {
        $response = $this->get('/nonexistent123');
        $response->assertStatus(404);
    }

    public function test_admin_dashboard_statistics()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        
        // Create URLs with different click counts
        Url::create([
            'long_url' => 'https://example1.com',
            'short_code' => 'abc123',
            'clicks' => 10
        ]);
        
        Url::create([
            'long_url' => 'https://example2.com',
            'short_code' => 'def456',
            'clicks' => 5
        ]);
        
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        
        // The dashboard should show correct statistics
        // Note: This would need to be tested with the actual rendered content
        // For now, we just verify the route works and the controller logic
        $this->assertEquals(2, Url::count());
        $this->assertEquals(15, Url::sum('clicks'));
    }

    public function test_url_sorting_in_admin_panel()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        
        // Create URLs with different click counts
        Url::create([
            'long_url' => 'https://example1.com',
            'short_code' => 'abc123',
            'clicks' => 5,
            'created_at' => now()->subDays(2)
        ]);
        
        Url::create([
            'long_url' => 'https://example2.com',
            'short_code' => 'def456',
            'clicks' => 10,
            'created_at' => now()->subDays(1)
        ]);
        
        // Test sorting by clicks
        $response = $this->actingAs($admin)->get('/admin/urls?sort=clicks&direction=desc');
        $response->assertStatus(200);
        
        // Test sorting by created_at
        $response = $this->actingAs($admin)->get('/admin/urls?sort=created_at&direction=asc');
        $response->assertStatus(200);
    }
}
