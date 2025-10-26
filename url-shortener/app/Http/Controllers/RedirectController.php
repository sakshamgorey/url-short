<?php

namespace App\Http\Controllers;

use App\Actions\RedirectToUrlAction;
use App\Exceptions\UrlNotFoundException;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    /**
     * Redirect to the original URL.
     */
    public function redirect(string $shortCode, RedirectToUrlAction $redirectToUrlAction)
    {
        try {
            $url = $redirectToUrlAction->execute($shortCode);
            
            // Redirect to the long URL with 301 status (permanent redirect)
            return redirect($url->long_url, 301);
        } catch (UrlNotFoundException $e) {
            abort(404);
        }
    }
}
