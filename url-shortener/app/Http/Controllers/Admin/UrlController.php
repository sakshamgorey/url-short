<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\DeleteUrlAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeleteUrlRequest;
use App\Models\Url;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UrlController extends Controller
{
    /**
     * Display a listing of URLs.
     */
    public function index(Request $request)
    {
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        $urls = Url::orderBy($sortBy, $sortDirection)
            ->paginate(15)
            ->withQueryString();
        
        return Inertia::render('Admin/Urls/Index', [
            'urls' => $urls,
            'sortBy' => $sortBy,
            'sortDirection' => $sortDirection,
        ]);
    }

    /**
     * Remove the specified URL from storage.
     */
    public function destroy(DeleteUrlRequest $request, DeleteUrlAction $deleteUrlAction)
    {
        $deleteUrlAction->execute($request->getUrl());
        
        return redirect()->route('admin.urls.index')
            ->with('success', 'URL deleted successfully.');
    }
}
