<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** F-11: kelola katalog, harga dasar & batas nego */
class ProductAdminController extends Controller
{
    public function index() { return view('admin.products.index', ['products' => Product::latest()->get()]); }
    public function create() { return view('admin.products.form', ['product' => new Product(['pattern' => 'kotak', 'color_hex' => '#9aa0a6', 'active' => true])]); }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:120', 'type' => 'required|string|max:40', 'color' => 'required|string|max:40',
            'color_hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'pattern' => 'required|in:kotak,bata,hexagon,diamond',
            'size' => 'required|string|max:60', 'quality' => 'nullable|string|max:150', 'description' => 'nullable|string|max:1000',
            'base_price' => 'required|numeric|min:1', 'nego_min_price' => 'required|numeric|min:1|lte:base_price',
            'image' => 'nullable|image|max:4096',
        ];
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules(), ['nego_min_price.lte' => 'Batas nego tidak boleh lebih tinggi dari harga dasar.']);
        $d['active'] = $r->boolean('active');
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('products', 'public');
        Product::create($d);
        return redirect()->route('admin.products.index')->with('ok', 'Produk ditambahkan ke katalog.');
    }

    public function edit(Product $product) { return view('admin.products.form', compact('product')); }

    public function update(Request $r, Product $product)
    {
        $d = $r->validate($this->rules(), ['nego_min_price.lte' => 'Batas nego tidak boleh lebih tinggi dari harga dasar.']);
        $d['active'] = $r->boolean('active');
        if ($r->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $d['image'] = $r->file('image')->store('products', 'public');
        } else unset($d['image']);
        $product->update($d);
        return redirect()->route('admin.products.index')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Produk yang sudah dipakai pesanan tidak boleh dihapus (FK restrict) -> cukup dinonaktifkan.
        if ($product->orderItems()->exists()) {
            $product->update(['active' => false]);
            return back()->with('err', 'Produk sudah dipakai pada pesanan, jadi hanya dinonaktifkan.');
        }
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return back()->with('ok', 'Produk dihapus.');
    }
}
