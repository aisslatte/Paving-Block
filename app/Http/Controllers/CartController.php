<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cart = array_intersect_key($cart, $products->all()); // buang produk yang sudah dinonaktifkan/dihapus
        return view('cart.index', compact('cart', 'products'));
    }

    public function add(Request $r, Product $product)
    {
        abort_unless($product->active, 404);
        $d = $r->validate(['area' => 'required|numeric|min:1|max:100000']);
        $cart = session('cart', []);
        $cart[$product->id] = round(($cart[$product->id] ?? 0) + $d['area'], 2);
        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('ok', $product->name . ' ditambahkan ke keranjang.');
    }

    public function update(Request $r, Product $product)
    {
        $d = $r->validate(['area' => 'required|numeric|min:1|max:100000']);
        $cart = session('cart', []);
        if (isset($cart[$product->id])) $cart[$product->id] = round($d['area'], 2);
        session(['cart' => $cart]);
        return back();
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);
        return back()->with('ok', 'Produk dihapus dari keranjang.');
    }
}
