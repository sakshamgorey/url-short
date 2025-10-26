<?php

namespace Tests\Feature\Actions;

use App\Actions\ShortenUrlAction;
use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortenUrlActionTest extends TestCase
{
    use RefreshDatabase;

    private ShortenUrlAction $action;

    protected function setUp(): void
    {
        parent::setUp();
        $this->action = new ShortenUrlAction();
    }

    public function test_shortens_new_url(): void
    {
        $longUrl = 'https://example.com';
        
        $url = $this->action->execute($longUrl);
        
        $this->assertInstanceOf(Url::class, $url);
        $this->assertEquals($longUrl, $url->long_url);
        $this->assertNotEmpty($url->short_code);
        $this->assertEquals(0, $url->clicks);
    }

    public function test_returns_existing_url_for_duplicate(): void
    {
        $longUrl = 'https://example.com';
        
        // Create existing URL
        $existingUrl = Url::factory()->create(['long_url' => $longUrl]);
        
        $url = $this->action->execute($longUrl);
        
        $this->assertEquals($existingUrl->id, $url->id);
        $this->assertEquals($existingUrl->short_code, $url->short_code);
    }

    public function test_generates_unique_short_codes(): void
    {
        $url1 = $this->action->execute('https://example1.com');
        $url2 = $this->action->execute('https://example2.com');
        
        $this->assertNotEquals($url1->short_code, $url2->short_code);
    }

    public function test_handles_multiple_duplicates_correctly(): void
    {
        $longUrl = 'https://example.com';
        
        // First call
        $url1 = $this->action->execute($longUrl);
        
        // Second call should return same URL
        $url2 = $this->action->execute($longUrl);
        
        $this->assertEquals($url1->id, $url2->id);
        $this->assertEquals(1, Url::where('long_url', $longUrl)->count());
    }
}


