<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::active()->paginate(16);
        return view('public.gallery', compact('galleries'));
    }
}
