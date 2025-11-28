<?php

namespace App\Http\Controllers;
use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class UrlShortenerController extends Controller
{
     public function index()
    {
        return view('shortener.index');
    }

    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $shortCode = $this->generateCode();

        $url = Url::create([
            'original_url' => $request->url,
            'short_code' => $shortCode
        ]);

        return redirect()->route('shortener.show', $shortCode);
    }

    public function show($code)
    {
        $url = Url::where('short_code', $code)->firstOrFail();
        return view('shortener.show', compact('url'));
    }

    public function redirect($code)
    {
        $url = Url::where('short_code', $code)->firstOrFail();

        $url->increment('clicks');

        return redirect()->away($url->original_url);
    }

    private function generateCode($length = 6)
    {
        return Str::random($length);
    }
}
