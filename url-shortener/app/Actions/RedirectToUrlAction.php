<?php

namespace App\Actions;

use App\Exceptions\UrlNotFoundException;
use App\Models\Url;

class RedirectToUrlAction
{
    /**
     * Execute the URL redirection action.
     *
     * @param string $shortCode The short code to redirect
     * @return Url The URL model with incremented clicks
     * @throws UrlNotFoundException
     */
    public function execute(string $shortCode): Url
    {
        $url = Url::where('short_code', $shortCode)->first();

        if (!$url) {
            throw new UrlNotFoundException($shortCode);
        }

        // Increment click counter
        $url->increment('clicks');

        return $url;
    }
}


