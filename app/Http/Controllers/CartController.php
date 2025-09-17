<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if(isset($cart[$product->id])){
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image_1' => $product->image_1 ? 'storage/products/'.$product->image_1 : null,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$productId])) unset($cart[$productId]);
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Item removed.');
    }

    public function updateQuantity(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$productId])){
            $change = (int)$request->input('quantity', 0);
            $newQuantity = $cart[$productId]['quantity'] + $change;

            if($newQuantity < 1) unset($cart[$productId]);
            else $cart[$productId]['quantity'] = $newQuantity;

            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)){
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        return redirect()->route('orders.checkout');
    }

    public function count()
    {
        $cart = session()->get('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        return response()->json(['count' => $count]);
    }
}