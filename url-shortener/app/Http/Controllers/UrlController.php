<?php

namespace App\Http\Controllers;

use App\Actions\ShortenUrlAction;
use App\Http\Requests\StoreUrlRequest;
use Inertia\Inertia;

class UrlController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        return Inertia::render('Home');
    }

    /**
     * Store a newly created URL.
     */
    public function store(StoreUrlRequest $request, ShortenUrlAction $shortenUrlAction)
    {
        $url = $shortenUrlAction->execute($request->getUrl());

        return back()->with('shortUrl', $url->short_url);
    }
}
