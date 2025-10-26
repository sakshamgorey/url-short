<?php

namespace App\Actions;

use App\Models\Url;
use App\Services\ShortCodeGenerator;

class ShortenUrlAction
{
    /**
     * Execute the URL shortening action.
     *
     * @param string $longUrl The URL to shorten
     * @return Url The created or existing URL model
     */
    public function execute(string $longUrl): Url
    {
        // Check if URL already exists
        $existingUrl = Url::where('long_url', $longUrl)->first();

        if ($existingUrl) {
            return $existingUrl;
        }

        // Create new URL record
        $url = Url::create([
            'long_url' => $longUrl,
            'short_code' => '', // Will be updated after we get the ID
        ]);

        // Generate short code from the ID
        $shortCode = ShortCodeGenerator::generate($url->id);
        $url->update(['short_code' => $shortCode]);

        return $url;
    }
}


