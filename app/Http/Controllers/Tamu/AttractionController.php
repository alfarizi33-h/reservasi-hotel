<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Attraction;

class AttractionController extends Controller
{
    public function index()
    {
        $attractions = Attraction::latest()->get();
        $categories = Attraction::distinct()->pluck('category');

        return view('tamu.attractions.index', compact('attractions', 'categories'));
    }
}
