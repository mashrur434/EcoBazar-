<?php

namespace App\Http\Controllers;
use App\Models\HotProducts;
use Illuminate\Http\Request;

class HotProductsController extends Controller
{
    public function index()
    {
        $hot_products = HotProducts::all();
        return view('welcome', compact('hot_products'));
    }

    public function store(Request $request)
    {
        HotProducts::create($request->all());
        return redirect()->back();
    }
}
