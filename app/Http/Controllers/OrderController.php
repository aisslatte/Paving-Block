<?php
namespace App\Http\Controllers;

use App\Models\{Message, Notice, Order, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /** F-03: halaman checkout (keranjang + titik lokasi) */
    public function checkout()
    {
        $cart = session('cart', []);
        $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cart = array_intersect_key($cart, $products->all()); // abaikan produk yang sudah nonaktif
        if (!$cart) return redirect()->route('catalog')->with('err', 'Keranjang masih kosong.');
        return view('orders.checkout', compact('cart', 'products'));
    }

    public function store(Request $r)
    {
        $cart = session('cart', []);
        $cart = array_intersect_key($cart, Product::active()->whereIn('id', array_keys($cart))->pluck('id', 'id')->all());
        abort_if(!$cart, 422, 'Keranjang kosong.');
        $d = $r->validate([
            'address' => 'required|string|max:500', 'note' => 'nullable|string|max:500',
            'lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180',
        ], ['lat.required' => 'Tandai titik lokasi pada peta terlebih dahulu.', 'lng.required' => 'Tandai titik lokasi pada peta terlebih dahulu.']);

        $order = DB::transaction(function () use ($d, $cart) {
            $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');
            $o = Order::create($d + ['code' => Order::makeCode(), 'user_id' => auth()->id(), 'est_area' => array_sum($cart)]);
            foreach ($cart as $pid => $area) {
                $o->items()->create(['product_id' => $pid, 'est_area' => $area, 'unit_price' => $products[$pid]->base_price]);
            }
            Message::system($o, 'Pesanan diajukan oleh pelanggan. Menunggu penjadwalan survei lokasi.');
            return $o;
        });
        session()->forget('cart');
        Notice::toRole('kantor', 'Pesanan baru', "Pesanan {$order->code} dari " . auth()->user()->name . ' menunggu dijadwalkan survei.', $order->id);
        return redirect()->route('orders.show', $order)->with('ok', 'Pesanan berhasil diajukan! Tim kami akan menjadwalkan survei lokasi.');
    }

    /** F-04: riwayat/daftar pesanan sesuai peran */
    public function index(Request $r)
    {
        Order::notifyLate();
        $u = auth()->user();
        $q = Order::with(['user', 'items.product'])->latest();
        match ($u->role) {
            'pelanggan' => $q->where('user_id', $u->id),
            'lapangan'  => $q->where(fn ($x) => $x->where('survey_officer_id', $u->id)->orWhere('install_officer_id', $u->id)),
            default     => null,
        };
        $counts = (clone $q)->reorder()->select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');
        if ($r->filled('status')) $q->where('status', $r->status);
        if ($s = $r->q) $q->where(fn ($x) => $x->where('code', 'like', "%$s%")->orWhereHas('user', fn ($w) => $w->where('name', 'like', "%$s%")));
        return view('orders.index', ['orders' => $q->paginate(12)->withQueryString(), 'counts' => $counts]);
    }

    private function authorizeOrder(Order $order): void
    {
        $u = auth()->user();
        abort_if($u->role === 'pelanggan' && $order->user_id !== $u->id, 403);
        abort_if($u->role === 'lapangan' && $order->survey_officer_id !== $u->id && $order->install_officer_id !== $u->id, 403);
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['user', 'items.product', 'messages.user', 'payments', 'surveyor', 'installer']);
        $u = auth()->user();
        $data = ['order' => $order];

        if ($u->role === 'kantor') {
            $data['officers'] = User::where('role', 'lapangan')->get();
            $data['busy'] = Order::with('installer', 'surveyor')->where('id', '!=', $order->id)
                ->whereNotIn('status', ['selesai', 'batal', 'selesai_pasang'])
                ->where(fn ($q) => $q->whereNotNull('install_date')->orWhereNotNull('survey_date'))->get();
            // Harga satuan awal untuk billing: dari kesepakatan nego (proporsional), jika ada
            $base = $order->baseTotal() ?: 1;
            $factor = $order->agreed_total ? $order->agreed_total / $base : 1;
            $data['prefill'] = $order->items->mapWithKeys(fn ($i) => [$i->id => $order->billed_at ? $i->unit_price : round($i->product->base_price * $factor)]);
        }
        return view('orders.show', $data);
    }

    public function nota(Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->billed_at, 404, 'Nota belum diterbitkan.');
        $order->load(['user', 'items.product', 'payments']);
        return view('orders.nota', compact('order'));
    }

    public function cancel(Order $order)
    {
        abort_unless($order->user_id === auth()->id() && $order->status === 'baru', 403);
        $order->update(['status' => 'batal']);
        Message::system($order, 'Pesanan dibatalkan oleh pelanggan.');
        return back()->with('ok', 'Pesanan dibatalkan.');
    }
}
