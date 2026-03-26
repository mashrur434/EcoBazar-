<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\HotProducts;
use App\Models\cars;
use App\Models\Vegetables;
use Illuminate\Http\Request;
use App\Models\Item;

class CartController extends Controller
{
    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('cart', compact('cart'));
    }
    public function addToCart($type,$id)
    
{
    
    
        $item = Item::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $item->name,
                "type" => $type,
                "Price" => $item->Price,
                "image" => $item->image,
                "quantity" => 1
            ];
        }

        

        session()->put('cart',$cart);

        return redirect()->route('cart')->with('success','Item added to cart');
    }
   public function update(Request $request, $id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {
        $quantity = $request->input('quantity', 1);

        $cart[$id]['quantity'] = $quantity;             // ✅ Update quantity
        $cart[$id]['Price'] = $cart[$id]['Price'] / $cart[$id]['quantity'] * $quantity; // optional if total price stored per item

        session()->put('cart', $cart);
    }

    return redirect()->route('cart')->with('success','Cart updated');
}
  public function removeCart($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart')->with('success','Item removed');
    }
    public function clearCart()
{
    session()->forget('cart');

    return redirect('/cart')->with('success','Cart cleared');
}

}


