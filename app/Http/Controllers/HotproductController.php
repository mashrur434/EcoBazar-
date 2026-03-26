<?php

namespace App\Http\Controllers;
use App\Models\HotProducts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HotProductsController extends Controller
{
    public function index()
    {
        $hot_products = HotProducts::all();
        return view('welcome', compact('hot_products'));
    }

    public function mergedItems()
    {
        $query1 = DB::table('cars')
            ->select('id','name','Price','image', DB::raw("'cars' as type"));
        $query2 = DB::table('hot_products')
            ->select('id','name','Price','image', DB::raw("'hot_products' as type"));

        $query3 = DB::table('vegetables')
            ->select('id','name','Price','image', DB::raw("'vegetables' as type"));

        $items = $query1->union($query2)->union($query3)->get();

        return view('welcome', compact('items'));
    }


    public function store(Request $request)
    {
        HotProducts::create($request->all());
        return redirect()->back();
    }
}
