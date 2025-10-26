<?php

namespace Tests\Unit;

use App\Services\ShortCodeGenerator;
use PHPUnit\Framework\TestCase;

class ShortCodeGeneratorTest extends TestCase
{
    public function test_generate_returns_short_code(): void
    {
        $code = ShortCodeGenerator::generate(1);
        $this->assertIsString($code);
        $this->assertGreaterThanOrEqual(6, strlen($code));
    }

    public function test_generate_returns_different_codes_for_different_ids(): void
    {
        $code1 = ShortCodeGenerator::generate(1);
        $code2 = ShortCodeGenerator::generate(2);
        
        $this->assertNotEquals($code1, $code2);
    }

    public function test_decode_returns_original_id(): void
    {
        $originalId = 123;
        $code = ShortCodeGenerator::generate($originalId);
        $decodedId = ShortCodeGenerator::decode($code);
        
        $this->assertEquals($originalId, $decodedId);
    }

    public function test_generate_throws_exception_for_invalid_id(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ShortCodeGenerator::generate(0);
    }

    public function test_decode_throws_exception_for_invalid_character(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ShortCodeGenerator::decode('invalid!');
    }

    public function test_generate_produces_consistent_results(): void
    {
        // Test that the same ID always produces the same code
        $code1 = ShortCodeGenerator::generate(123);
        $code2 = ShortCodeGenerator::generate(123);
        
        $this->assertEquals($code1, $code2);
    }

    public function test_generate_produces_different_codes_for_consecutive_ids(): void
    {
        $code1 = ShortCodeGenerator::generate(1);
        $code2 = ShortCodeGenerator::generate(2);
        $code3 = ShortCodeGenerator::generate(3);
        
        $this->assertNotEquals($code1, $code2);
        $this->assertNotEquals($code2, $code3);
        $this->assertNotEquals($code1, $code3);
    }

    public function test_generate_handles_large_ids(): void
    {
        $largeId = 999999;
        $code = ShortCodeGenerator::generate($largeId);
        
        $this->assertIsString($code);
        $this->assertGreaterThanOrEqual(6, strlen($code));
        
        // Should be able to decode back to original ID
        $decodedId = ShortCodeGenerator::decode($code);
        $this->assertEquals($largeId, $decodedId);
    }

    public function test_generate_ensures_minimum_length(): void
    {
        // Test with small IDs to ensure minimum 6 characters
        $code1 = ShortCodeGenerator::generate(1);
        $code2 = ShortCodeGenerator::generate(10);
        $code3 = ShortCodeGenerator::generate(100);
        
        $this->assertGreaterThanOrEqual(6, strlen($code1));
        $this->assertGreaterThanOrEqual(6, strlen($code2));
        $this->assertGreaterThanOrEqual(6, strlen($code3));
    }

    public function test_decode_handles_empty_string(): void
    {
        // Empty string should decode to 0
        $result = ShortCodeGenerator::decode('');
        $this->assertEquals(0, $result);
    }

    public function test_round_trip_encoding_decoding(): void
    {
        $testIds = [1, 10, 100, 1000, 10000, 100000, 999999];
        
        foreach ($testIds as $id) {
            $code = ShortCodeGenerator::generate($id);
            $decodedId = ShortCodeGenerator::decode($code);
            $this->assertEquals($id, $decodedId, "Failed for ID: {$id}");
        }
    }
}
