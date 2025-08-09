<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    // Show the form
    public function index()
    {
        return view('welcome');
    }

    // Handle URL shortening
    public function shorten(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url',
        ]);

        // Generate unique short code
        do {
            $shortCode = Str::random(6);
        } while (Url::where('short_code', $shortCode)->exists());

        // Store in DB
        $url = Url::create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
        ]);

        // Return view with short URL
        return view('welcome', ['shortUrl' => url($shortCode)]);
    }

    // Redirect short URL to original
    public function redirect($shortCode)
    {
        $url = Url::where('short_code', $shortCode)->first();

        if (!$url) {
            return abort(404);
        }

        return redirect($url->original_url);
    }
}
