<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Get 8 random products for homepage
        $products = DB::table('products')->limit(8)->get();

        return view('pages.home', compact('products'));
    }
}
