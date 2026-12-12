<?php
namespace App\Http\Controllers;

use App\Models\{Message, Order, Payment};
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /** F-10: dashboard pemantauan + rekap pendapatan */
    public function dashboard()
    {
        Order::notifyLate();
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        $verified = Payment::where('status', 'verified')->get();

        $monthly = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth())
            ->mapWithKeys(fn ($m) => [$m->translatedFormat('M Y') => (float) $verified->filter(fn ($p) => $p->paid_on->isSameMonth($m))->sum('amount')]);
        $daily = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay())
            ->mapWithKeys(fn ($d) => [$d->format('d/m') => (float) $verified->filter(fn ($p) => $p->paid_on->isSameDay($d))->sum('amount')]);

        $billed = $orders->whereNotIn('status', ['batal', 'baru', 'survei_dijadwalkan', 'sudah_diukur']);
        return view('admin.dashboard', [
            'orders'     => $orders->take(10),
            'total'      => $orders->count(),
            'newCount'   => $orders->where('status', 'baru')->count(),
            'active'     => $orders->whereNotIn('status', ['selesai', 'batal'])->count(),
            'monthRev'   => (float) $verified->filter(fn ($p) => $p->paid_on->isSameMonth(now()))->sum('amount'),
            'totalRev'   => (float) $verified->sum('amount'),
            'receivable' => max(0, (float) $billed->sum('grand_total') - (float) $verified->whereIn('order_id', $billed->pluck('id'))->sum('amount')),
            'byStatus'   => $orders->groupBy('status')->map->count(),
            'byPayment'  => $orders->groupBy('payment_status')->map->count(),
            'monthly'    => $monthly, 'daily' => $daily,
            'pending'    => Message::with(['order.items.product', 'order.user', 'user'])->where('needs_owner', true)->whereNull('decision')->latest()->get(),
            'payments'   => Payment::with('order.user')->where('status', 'verified')->latest('paid_on')->take(10)->get(),
        ]);
    }

    public function rekapCsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $rows = Payment::with('order.user')->where('status', 'verified')->orderBy('paid_on')->get();
        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fputcsv($f, ['Tanggal', 'Kode Pesanan', 'Pelanggan', 'Jenis', 'Nominal']);
            foreach ($rows as $p) fputcsv($f, [$p->paid_on->format('Y-m-d'), $p->order->code, $p->order->user->name, $p->type, (int) $p->amount]);
            fclose($f);
        }, 'rekap-pendapatan-' . date('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
