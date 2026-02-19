<?php

namespace App\Http\Controllers;
use App\Models\Vegetables;
use Illuminate\Http\Request;

class VegetablesController extends Controller
{
    public function index()
    {
        $vegetables = Vegetables::all();
        return view('welcome', compact('vegetables'));
    }

    public function store(Request $request)
    {
        Vegetables::create($request->all());
        return redirect()->back();
    }
}
