<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;

class UrlController extends Controller
{
    public function shorten(Request $request)
{
    
    $request->validate([
        'original_url' => 'required|url',
        'short_code'   => 'required|alpha_dash|unique:urls,short_code',
    ]);

    
    Url::create([
        'original_url' => $request->input('original_url'),
        'short_code'   => $request->input('short_code'),
    ]);

    
    return redirect('/')->with('success', $request->input('short_code'));
}
public function goto($code)
{
   
    $urlData = Url::where('short_code', $code)->first();

    if ($urlData) {
        return redirect($urlData->original_url);
    }

    
    abort(404);
}
}