<?php

namespace App\Http\Controllers;
use App\Models\cars;
use Illuminate\Http\Request;

class carsController extends Controller
{
    public function index()
    {
        $cars = cars::all();
        return view('welcome', compact('cars'));
    }

    public function store(Request $request)
    {
        cars::create($request->all());
        return redirect()->back();
    }
}
