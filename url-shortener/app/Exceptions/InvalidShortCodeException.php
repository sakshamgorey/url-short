<?php

namespace App\Exceptions;

use Exception;

class InvalidShortCodeException extends Exception
{
    /**
     * Create a new exception instance.
     */
    public function __construct(string $shortCode)
    {
        parent::__construct("Invalid short code format: '{$shortCode}'");
    }
}


