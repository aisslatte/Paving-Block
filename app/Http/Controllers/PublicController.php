<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('home', ['products' => Product::active()->latest()->take(6)->get()]);
    }

    /** F-01: katalog + pencarian + filter */
    public function catalog(Request $r)
    {
        $q = Product::active();
        if ($s = $r->q) $q->where(fn ($x) => $x->where('name', 'like', "%$s%")->orWhere('description', 'like', "%$s%"));
        foreach (['type', 'color'] as $f) if ($r->filled($f)) $q->where($f, $r->input($f));
        if ($r->filled('size')) $q->where('size', 'like', '%' . $r->size . '%');
        match ($r->sort) {
            'murah' => $q->orderBy('base_price'),
            'mahal' => $q->orderByDesc('base_price'),
            default => $q->latest(),
        };
        return view('catalog.index', [
            'products' => $q->paginate(9)->withQueryString(),
            'types'    => Product::active()->distinct()->pluck('type'),
            'colors'   => Product::active()->distinct()->pluck('color'),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->active, 404);
        $related = Product::active()->where('id', '!=', $product->id)->where('type', $product->type)->take(3)->get();
        return view('catalog.show', compact('product', 'related'));
    }

    /** F-02: kalkulator estimasi awal */
    public function calculator()
    {
        return view('catalog.calculator', ['products' => Product::active()->get(['id', 'name', 'base_price', 'color_hex', 'size'])]);
    }

    public function faq() { return view('catalog.faq'); }
}
