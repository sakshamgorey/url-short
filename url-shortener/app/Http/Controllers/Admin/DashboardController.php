<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\GetUrlStatisticsAction;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(GetUrlStatisticsAction $getUrlStatisticsAction)
    {
        $statistics = $getUrlStatisticsAction->execute();
        
        return Inertia::render('Admin/Dashboard', $statistics);
    }
}
