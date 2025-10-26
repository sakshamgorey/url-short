<?php

namespace App\Actions\Admin;

use App\Models\Url;

class GetUrlStatisticsAction
{
    /**
     * Execute the URL statistics retrieval action.
     *
     * @return array<string, int> Statistics array with totalLinks and totalClicks
     */
    public function execute(): array
    {
        return [
            'totalLinks' => Url::count(),
            'totalClicks' => Url::sum('clicks'),
        ];
    }
}


