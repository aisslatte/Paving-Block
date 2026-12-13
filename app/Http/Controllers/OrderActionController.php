<?php
namespace App\Http\Controllers;

use App\Models\{Message, Notice, Order, Payment, User};
use Illuminate\Http\Request;

class OrderActionController extends Controller
{
    /* ───────── KANTOR: jadwal survei (F-08, F-09) ───────── */
    public function scheduleSurvey(Request $r, Order $order)
    {
        abort_unless(in_array($order->status, ['baru', 'survei_dijadwalkan']), 422);
        $d = $r->validate(['survey_date' => 'required|date|after_or_equal:today', 'survey_officer_id' => 'required|exists:users,id']);
        abort_unless(User::where('id', $d['survey_officer_id'])->where('role', 'lapangan')->exists(), 422);

        $clash = Order::where('id', '!=', $order->id)->where('survey_officer_id', $d['survey_officer_id'])
            ->whereDate('survey_date', $d['survey_date'])->where('status', 'survei_dijadwalkan')->count();
        if ($clash >= 3) return back()->withErrors(['survey_date' => 'Karyawan lapangan sudah memiliki 3 survei pada tanggal itu.'])->withInput();

        $order->update($d + ['status' => 'survei_dijadwalkan']);
        $tgl = $order->survey_date->translatedFormat('d F Y');
        Message::system($order, "Survei lokasi dijadwalkan pada {$tgl}.");
        Notice::send($order->user_id, 'Survei dijadwalkan', "Survei lokasi pesanan {$order->code} dijadwalkan pada {$tgl}.", $order->id);
        Notice::send($d['survey_officer_id'], 'Tugas survei baru', "Survei {$order->code} pada {$tgl}. Lokasi: {$order->maps_url}", $order->id);
        return back()->with('ok', 'Survei dijadwalkan dan tautan lokasi dikirim ke karyawan lapangan.');
    }

    /* ───────── LAPANGAN: hasil ukur (F-07) ───────── */
    public function measure(Request $r, Order $order)
    {
        abort_unless($order->status === 'survei_dijadwalkan' && $order->survey_officer_id === auth()->id(), 403);
        $d = $r->validate([
            'length' => 'required|numeric|min:0.1|max:100000', 'width' => 'required|numeric|min:0.1|max:100000',
            'surface' => 'required|in:tanah,semen,aspal,paving_lama,lainnya', 'surface_note' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:5120',
        ]);
        $area = round($d['length'] * $d['width'], 2);
        $path = $r->hasFile('photo') ? $r->file('photo')->store('survey', 'public') : null;

        $totalEst = $order->items->sum('est_area') ?: 1;
        foreach ($order->items as $it) $it->update(['final_area' => round($it->est_area * $area / $totalEst, 2)]);

        $order->update(['length' => $d['length'], 'width' => $d['width'], 'area' => $area, 'surface' => $d['surface'],
            'surface_note' => $d['surface_note'] ?? null, 'survey_photo' => $path, 'surveyed_at' => now(), 'status' => 'sudah_diukur']);

        $diff = $area - (float) $order->est_area;
        $txt = "Hasil ukur: {$d['length']} m × {$d['width']} m = {$area} m² (perkiraan Anda " . (float) $order->est_area . " m²"
            . ($diff ? ', selisih ' . ($diff > 0 ? '+' : '') . round($diff, 2) . ' m²' : '') . '). Jumlah paving disesuaikan.';
        Message::system($order, $txt);
        Notice::send($order->user_id, 'Hasil ukur tersedia', $txt, $order->id);
        Notice::toRole('kantor', 'Hasil ukur masuk', "{$order->code}: luas {$area} m². Siap dinegosiasikan.", $order->id);
        return redirect()->route('orders.show', $order)->with('ok', 'Hasil ukur tersimpan. Luas dan kebutuhan paving dihitung otomatis.');
    }

    /* ───────── CHAT & NEGO (F-05) ───────── */
    public function message(Request $r, Order $order)
    {
        $u = auth()->user();
        abort_if($u->role === 'pelanggan' && $order->user_id !== $u->id, 403);
        abort_if(in_array($order->status, ['batal', 'selesai']), 422);
        $d = $r->validate([
            'kind' => 'required|in:chat,offer', 'body' => 'required_if:kind,chat|nullable|string|max:1000',
            'amount' => 'required_if:kind,offer|nullable|numeric|min:1',
        ]);

        if ($d['kind'] === 'chat') {
            Message::create(['order_id' => $order->id, 'user_id' => $u->id, 'kind' => 'chat', 'body' => $d['body']]);
            $this->notifyOther($order, $u, 'Pesan baru', "Pesan baru pada pesanan {$order->code}.");
            return back();
        }

        abort_unless($order->status === 'sudah_diukur' && in_array($u->role, ['pelanggan', 'kantor']), 403, 'Tawaran hanya bisa dibuat setelah hasil ukur masuk.');
        $needs = $d['amount'] < $order->floor();
        Message::create(['order_id' => $order->id, 'user_id' => $u->id, 'kind' => 'offer', 'body' => $d['body'] ?? null,
            'amount' => $d['amount'], 'needs_owner' => $needs]);
        if ($needs) {
            if ($u->role === 'pelanggan') Notice::toRole('kantor', 'Tawaran pelanggan diteruskan ke owner', "{$order->code}: tawaran di bawah batas nego, menunggu keputusan owner.", $order->id);
            Notice::toRole('owner', 'Permintaan di bawah harga dasar', "{$order->code}: tawaran Rp " . number_format($d['amount'], 0, ',', '.') . ' di bawah batas nego. Mohon keputusan Anda.', $order->id);
            return back()->with('ok', 'Tawaran dikirim. Karena di bawah batas nego, tawaran diteruskan ke owner untuk persetujuan.');
        }
        $this->notifyOther($order, $u, 'Tawaran harga baru', "Tawaran baru pada pesanan {$order->code}.");
        return back()->with('ok', 'Tawaran dikirim.');
    }

    public function accept(Message $message)
    {
        $u = auth()->user();
        $order = $message->order;
        abort_unless($order->status === 'sudah_diukur' && $message->kind === 'offer', 422);
        abort_unless(in_array($u->role, ['pelanggan', 'kantor']) && $message->user_id !== $u->id, 403);
        abort_if($u->role === 'pelanggan' && $order->user_id !== $u->id, 403);
        $ok = ($message->decision === null && !$message->needs_owner) || $message->decision === 'approved';
        abort_unless($ok, 422, 'Tawaran ini belum bisa disetujui (menunggu keputusan owner atau sudah diproses).');

        $message->update(['decision' => 'accepted']);
        $order->update(['agreed_total' => $message->amount]);
        Message::system($order, 'Harga disepakati: Rp ' . number_format($message->amount, 0, ',', '.') . ' (material). Karyawan kantor akan menerbitkan billing.');
        $this->notifyOther($order, $u, 'Harga disepakati', "Harga pesanan {$order->code} disepakati.");
        return back()->with('ok', 'Harga disepakati dan tersimpan pada pesanan.');
    }

    /** Owner memutuskan tawaran di bawah batas nego */
    public function decide(Request $r, Message $message)
    {
        $d = $r->validate(['decision' => 'required|in:approved,rejected']);
        abort_unless($message->needs_owner && $message->decision === null, 422);
        $order = $message->order;
        $message->update(['decision' => $d['decision']]);
        $nom = 'Rp ' . number_format($message->amount, 0, ',', '.');
        if ($d['decision'] === 'approved') {
            $order->update(['approved_floor' => $order->approved_floor === null ? $message->amount : min($order->approved_floor, $message->amount)]);
            Message::system($order, "Owner menyetujui tawaran {$nom}. Tawaran dapat disepakati.");
        } else {
            Message::system($order, "Owner menolak tawaran {$nom}. Silakan ajukan tawaran lain.");
        }
        Notice::send($order->user_id, 'Keputusan owner', "Tawaran {$nom} pada {$order->code} " . ($d['decision'] === 'approved' ? 'disetujui.' : 'ditolak.'), $order->id);
        Notice::toRole('kantor', 'Keputusan owner', "Tawaran {$nom} pada {$order->code} " . ($d['decision'] === 'approved' ? 'disetujui.' : 'ditolak.'), $order->id);
        return back()->with('ok', 'Keputusan tersimpan.');
    }

    /* ───────── KANTOR: billing & nota (F-06) ───────── */
    public function billing(Request $r, Order $order)
    {
        abort_unless($order->status === 'sudah_diukur', 422);
        $r->validate(['unit' => 'required|array', 'unit.*' => 'required|numeric|min:1']);
        $mat = 0;
        foreach ($order->items as $it) $mat += (float) ($r->unit[$it->id] ?? abort(422)) * $it->qty;
        $mat = round($mat);
        if ($mat < $order->floor()) {
            return back()->withErrors(['unit' => 'Total material di bawah batas nego owner (Rp ' . number_format($order->floor(), 0, ',', '.') . '). Minta persetujuan owner lewat chat nego.'])->withInput();
        }
        foreach ($order->items as $it) $it->update(['unit_price' => $r->unit[$it->id]]);

        $ship = config('paving.shipping_fee');
        $inst = round($order->qtyTotal() * config('paving.install_per_m2'));
        $grand = $mat + $ship + $inst;
        $order->update(['material_total' => $mat, 'shipping_fee' => $ship, 'install_fee' => $inst, 'grand_total' => $grand,
            'dp_amount' => round($grand * config('paving.dp_percent') / 100), 'billed_at' => now(), 'status' => 'menunggu_dp']);

        $order->refresh();
        Message::system($order, 'Billing diterbitkan. Total Rp ' . number_format($grand, 0, ',', '.') . ', DP Rp ' . number_format($order->dp_amount, 0, ',', '.') . '.');
        Notice::send($order->user_id, 'Nota & billing tersedia', "Total pesanan {$order->code}: Rp " . number_format($grand, 0, ',', '.') . '. Silakan bayar DP Rp ' . number_format($order->dp_amount, 0, ',', '.') . '.', $order->id);
        return back()->with('ok', 'Billing & nota diterbitkan. Total dihitung otomatis oleh sistem.');
    }

    /* ───────── PELANGGAN: konfirmasi pembayaran ───────── */
    public function pay(Request $r, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $type = match ($order->status) { 'menunggu_dp' => 'dp', 'selesai_pasang' => 'pelunasan', default => abort(422, 'Pembayaran belum dapat dikonfirmasi pada tahap ini.') };
        abort_if($order->payments()->where('type', $type)->where('status', 'pending')->exists(), 422, 'Konfirmasi sebelumnya masih menunggu verifikasi.');
        $d = $r->validate(['amount' => 'required|numeric|min:1', 'bank' => 'required|string|max:40', 'sender' => 'required|string|max:80',
            'paid_on' => 'required|date|before_or_equal:today', 'proof' => 'nullable|image|max:5120']);
        $proof = $r->hasFile('proof') ? $r->file('proof')->store('proof', 'public') : null;
        Payment::create(['order_id' => $order->id, 'user_id' => auth()->id(), 'type' => $type, 'proof' => $proof] + collect($d)->except('proof')->all());
        Message::system($order, ($type === 'dp' ? 'Pelanggan mengonfirmasi pembayaran DP' : 'Pelanggan mengonfirmasi pelunasan') . ' Rp ' . number_format($d['amount'], 0, ',', '.') . '. Menunggu verifikasi.');
        Notice::toRole('kantor', 'Konfirmasi pembayaran', "{$order->code}: pembayaran Rp " . number_format($d['amount'], 0, ',', '.') . ' menunggu verifikasi.', $order->id);
        return back()->with('ok', 'Konfirmasi pembayaran terkirim. Menunggu verifikasi karyawan kantor.');
    }

    /** KANTOR: verifikasi pembayaran */
    public function verify(Request $r, Payment $payment)
    {
        abort_unless($payment->status === 'pending', 422);
        $d = $r->validate(['decision' => 'required|in:approve,reject', 'note' => 'nullable|string|max:200']);
        $order = $payment->order;
        $nom = 'Rp ' . number_format($payment->amount, 0, ',', '.');

        if ($d['decision'] === 'reject') {
            $payment->update(['status' => 'rejected', 'reject_note' => $d['note'] ?? null, 'verified_by' => auth()->id(), 'verified_at' => now()]);
            Message::system($order, "Pembayaran {$nom} ditolak" . ($d['note'] ? ": {$d['note']}" : '.'));
            Notice::send($order->user_id, 'Pembayaran ditolak', "Pembayaran {$nom} untuk {$order->code} ditolak. " . ($d['note'] ?? 'Silakan konfirmasi ulang.'), $order->id);
            return back()->with('ok', 'Pembayaran ditolak, pelanggan diberi tahu.');
        }

        $payment->update(['status' => 'verified', 'verified_by' => auth()->id(), 'verified_at' => now()]);
        $order->load('payments');
        if ($payment->type === 'dp' && $order->paidTotal() + 1 < (float) $order->dp_amount) {
            // Nominal belum memenuhi DP: status tetap "Menunggu DP", pelanggan diminta menambah.
            $kurang = 'Rp ' . number_format((float) $order->dp_amount - $order->paidTotal(), 0, ',', '.');
            Message::system($order, "Pembayaran {$nom} diterima, tetapi DP belum penuh. Kekurangan DP {$kurang}.");
            Notice::send($order->user_id, 'DP belum penuh', "Pembayaran {$nom} untuk {$order->code} diterima. Kekurangan DP {$kurang}, silakan konfirmasi sisanya.", $order->id);
        } elseif ($payment->type === 'dp') {
            $order->update(['payment_status' => 'dp', 'status' => 'dp_diterima']);
            Message::system($order, "Pembayaran DP {$nom} diterima. Pemasangan akan dijadwalkan.");
            Notice::send($order->user_id, 'Pembayaran DP diterima', "DP {$nom} untuk {$order->code} sudah diverifikasi. Estimasi pemasangan akan segera diinformasikan.", $order->id);
        } elseif ($order->paidTotal() + 1 >= (float) $order->grand_total) {
            $order->update(['payment_status' => 'lunas', 'status' => 'selesai', 'finished_at' => now()]);
            Message::system($order, "Pelunasan {$nom} diterima. Pesanan LUNAS dan selesai. Terima kasih!");
            Notice::send($order->user_id, 'Pesanan selesai', "Pesanan {$order->code} lunas dan selesai. Terima kasih telah memesan!", $order->id);
        } else {
            Message::system($order, "Pembayaran {$nom} diterima, sisa tagihan Rp " . number_format($order->remaining(), 0, ',', '.') . '.');
            Notice::send($order->user_id, 'Pembayaran diterima sebagian', "Sisa tagihan {$order->code}: Rp " . number_format($order->remaining(), 0, ',', '.') . '.', $order->id);
        }
        return back()->with('ok', 'Pembayaran diverifikasi dan status diperbarui.');
    }

    /* ───────── KANTOR: jadwal pemasangan & estimasi selesai (F-09) ───────── */
    public function scheduleInstall(Request $r, Order $order)
    {
        abort_unless(in_array($order->status, ['dp_diterima', 'dijadwalkan']), 422, 'Pemasangan dijadwalkan setelah DP diterima.');
        $d = $r->validate(['install_date' => 'required|date|after_or_equal:today', 'est_finish' => 'required|date|after_or_equal:install_date', 'install_officer_id' => 'required|exists:users,id']);
        abort_unless(User::where('id', $d['install_officer_id'])->where('role', 'lapangan')->exists(), 422);

        $clash = Order::where('id', '!=', $order->id)->where('install_officer_id', $d['install_officer_id'])
            ->whereIn('status', ['dijadwalkan', 'dipasang'])
            ->whereDate('install_date', '<=', $d['est_finish'])->whereDate('est_finish', '>=', $d['install_date'])->first();
        if ($clash) return back()->withErrors(['install_date' => "Bentrok dengan pesanan {$clash->code} ({$clash->install_date->format('d M')}–{$clash->est_finish->format('d M')}) milik karyawan tersebut."])->withInput();

        $order->update($d + ['status' => 'dijadwalkan', 'late_notified' => false]);
        $tgl = $order->install_date->translatedFormat('d F Y');
        $fin = $order->est_finish->translatedFormat('d F Y');
        Message::system($order, "Pemasangan dijadwalkan mulai {$tgl}, estimasi selesai {$fin}.");
        Notice::send($order->user_id, 'Estimasi pemasangan', "Pemasangan {$order->code} mulai {$tgl}, estimasi selesai {$fin}.", $order->id);
        Notice::send($d['install_officer_id'], 'Tugas pemasangan baru', "Pasang {$order->code} mulai {$tgl}. Lokasi: {$order->maps_url}", $order->id);
        return back()->with('ok', 'Jadwal pemasangan dan estimasi selesai tersimpan.');
    }

    /* ───────── LAPANGAN: update status pemasangan ───────── */
    public function progress(Order $order)
    {
        abort_unless($order->install_officer_id === auth()->id(), 403);
        if ($order->status === 'dijadwalkan') {
            $order->update(['status' => 'dipasang']);
            Message::system($order, 'Pemasangan dimulai oleh ' . auth()->user()->name . '.');
            Notice::send($order->user_id, 'Pemasangan dimulai', "Tim memulai pemasangan pesanan {$order->code}.", $order->id);
        } elseif ($order->status === 'dipasang') {
            $order->update(['status' => 'selesai_pasang']);
            $order->load('payments');
            Message::system($order, 'Pemasangan selesai. Menunggu pelunasan Rp ' . number_format($order->remaining(), 0, ',', '.') . '.');
            Notice::send($order->user_id, 'Pemasangan selesai', "Pemasangan {$order->code} selesai. Silakan lunasi sisa Rp " . number_format($order->remaining(), 0, ',', '.') . '.', $order->id);
            Notice::toRole('kantor', 'Pemasangan selesai', "{$order->code} selesai dipasang, menunggu pelunasan.", $order->id);
        } else abort(422);
        return back()->with('ok', 'Status pemasangan diperbarui.');
    }

    private function notifyOther(Order $order, User $actor, string $title, string $body): void
    {
        if ($actor->role === 'pelanggan') Notice::toRole('kantor', $title, $body, $order->id);
        else Notice::send($order->user_id, $title, $body, $order->id);
    }
}
