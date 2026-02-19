<?php

namespace App\Http\Controllers;

use App\Models\products;
use Illuminate\Http\Request;

class productController extends Controller
{
    public function index()
    {
        $products = products::all();
        return view('welcome', compact('products'));
    }

    public function store(Request $request)
    {
        products::create($request->all());
        return redirect()->back();
    }
}





