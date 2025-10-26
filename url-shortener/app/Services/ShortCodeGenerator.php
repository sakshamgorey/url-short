<?php

namespace App\Services;

class ShortCodeGenerator
{
    private const BASE_62_CHARS = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    
    /**
     * Generate a short code from an ID using base-62 encoding
     */
    public static function generate(int $id): string
    {
        if ($id <= 0) {
            throw new \InvalidArgumentException('ID must be positive');
        }
        
        $code = '';
        $base = strlen(self::BASE_62_CHARS);
        
        while ($id > 0) {
            $code = self::BASE_62_CHARS[$id % $base] . $code;
            $id = intval($id / $base);
        }
        
        // Ensure minimum 6 characters with padding
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Decode a short code back to an ID
     */
    public static function decode(string $code): int
    {
        $base = strlen(self::BASE_62_CHARS);
        $id = 0;
        
        for ($i = 0; $i < strlen($code); $i++) {
            $char = $code[$i];
            $pos = strpos(self::BASE_62_CHARS, $char);
            
            if ($pos === false) {
                throw new \InvalidArgumentException("Invalid character in short code: {$char}");
            }
            
            $id = $id * $base + $pos;
        }
        
        return $id;
    }
}


