<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;   // ← VERY IMPORTANT (Missing)
use App\Models\Category;  // optional if needed

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('frontend.home.index', compact('products'));
    }
}
