<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function home() {
        $allProducts = Product::with(['gender', 'categories'])->get();
        return view('home', [
            'products' => $allProducts
        ]);
    }

    public function about() {
        return view('about');
    }
}
