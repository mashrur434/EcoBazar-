<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemsController extends Controller
{
    // show all items
   public function index()
{
    $items = Item::with('detail')->get();   // ✅ load relationship

    return view('welcome', compact('items'));
}
}
