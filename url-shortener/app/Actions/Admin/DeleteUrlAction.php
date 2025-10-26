<?php

namespace App\Actions\Admin;

use App\Models\Url;

class DeleteUrlAction
{
    /**
     * Execute the URL deletion action.
     *
     * @param Url $url The URL model to delete
     * @return bool True if deletion was successful
     */
    public function execute(Url $url): bool
    {
        return $url->delete();
    }
}


