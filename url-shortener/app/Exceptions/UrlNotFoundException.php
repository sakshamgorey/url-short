<?php

namespace App\Exceptions;

use Exception;

class UrlNotFoundException extends Exception
{
    /**
     * Create a new exception instance.
     */
    public function __construct(string $shortCode)
    {
        parent::__construct("URL with short code '{$shortCode}' not found.");
    }
}


