<?php

namespace Tests\Feature\Requests;

use App\Http\Requests\StoreUrlRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreUrlRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validates_required_url(): void
    {
        $request = new StoreUrlRequest();
        $validator = Validator::make([], $request->rules());
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('long_url', $validator->errors()->toArray());
    }

    public function test_validates_url_format(): void
    {
        $request = new StoreUrlRequest();
        $validator = Validator::make([
            'long_url' => 'not-a-url'
        ], $request->rules());
        
        $this->assertTrue($validator->fails());
    }

    public function test_validates_url_starts_with_http(): void
    {
        $request = new StoreUrlRequest();
        $validator = Validator::make([
            'long_url' => 'ftp://example.com'
        ], $request->rules());
        
        $this->assertTrue($validator->fails());
    }

    public function test_accepts_valid_https_url(): void
    {
        $request = new StoreUrlRequest();
        $validator = Validator::make([
            'long_url' => 'https://example.com'
        ], $request->rules());
        
        $this->assertFalse($validator->fails());
    }

    public function test_accepts_valid_http_url(): void
    {
        $request = new StoreUrlRequest();
        $validator = Validator::make([
            'long_url' => 'http://example.com'
        ], $request->rules());
        
        $this->assertFalse($validator->fails());
    }

    public function test_validates_url_length(): void
    {
        $request = new StoreUrlRequest();
        $longUrl = 'https://example.com/' . str_repeat('a', 2048);
        
        $validator = Validator::make([
            'long_url' => $longUrl
        ], $request->rules());
        
        $this->assertTrue($validator->fails());
    }

    public function test_get_url_returns_validated_url(): void
    {
        $request = new StoreUrlRequest();
        $request->merge(['long_url' => 'https://example.com']);
        
        // Simulate validation by manually setting the validator
        $validator = Validator::make($request->all(), $request->rules());
        $request->setValidator($validator);
        
        $this->assertEquals('https://example.com', $request->getUrl());
    }
}
