<?php

namespace Tests\Feature\Actions;

use App\Actions\RedirectToUrlAction;
use App\Exceptions\UrlNotFoundException;
use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectToUrlActionTest extends TestCase
{
    use RefreshDatabase;

    private RedirectToUrlAction $action;

    protected function setUp(): void
    {
        parent::setUp();
        $this->action = new RedirectToUrlAction();
    }

    public function test_redirects_to_existing_url(): void
    {
        $url = Url::factory()->create(['clicks' => 5]);
        
        $result = $this->action->execute($url->short_code);
        
        $this->assertInstanceOf(Url::class, $result);
        $this->assertEquals($url->id, $result->id);
        
        $url->refresh();
        $this->assertEquals(6, $url->clicks);
    }

    public function test_throws_exception_for_nonexistent_short_code(): void
    {
        $this->expectException(UrlNotFoundException::class);
        $this->expectExceptionMessage("URL with short code 'nonexistent' not found.");
        
        $this->action->execute('nonexistent');
    }

    public function test_increments_clicks_correctly(): void
    {
        $url = Url::factory()->create(['clicks' => 0]);
        
        $this->action->execute($url->short_code);
        $this->action->execute($url->short_code);
        
        $url->refresh();
        $this->assertEquals(2, $url->clicks);
    }
}


