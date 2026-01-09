<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function store(Request $request, Product $product)
    {
        if ($product->stock <= 0) {
            if($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Product is currently out of stock'], 422);
            }
            return redirect()->back()->with('error', 'This item is currently out of stock.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'quantity' => 1,
                'price' => $product->price,
                'image_path' => $product->image_path,
                'fabric' => $product->fabric,
            ];
        }

        session()->put('cart', $cart);
        
        // Return JSON for AJAX or redirect
        if($request->wantsJson()) {
             return response()->json(['success' => true, 'totalItems' => count($cart), 'message' => 'Added to bag']);
        }

        if ($request->query('checkout')) {
            return redirect()->route('checkout.index');
        }

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Cart updated successfully');
        }
    }

    public function destroy(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
             return redirect()->back()->with('success', 'Product removed successfully');
        }
    }
}
