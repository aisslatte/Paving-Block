<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** 9 status pertama = alur normal; 'batal' di luar alur */
    const STATUS = [
        'baru'               => 'Pesanan Diajukan',
        'survei_dijadwalkan' => 'Survei Dijadwalkan',
        'sudah_diukur'       => 'Sudah Diukur · Nego',
        'menunggu_dp'        => 'Menunggu DP',
        'dp_diterima'        => 'DP Diterima',
        'dijadwalkan'        => 'Pemasangan Dijadwalkan',
        'dipasang'           => 'Sedang Dipasang',
        'selesai_pasang'     => 'Menunggu Pelunasan',
        'selesai'            => 'Selesai',
        'batal'              => 'Dibatalkan',
    ];
    const PAYMENT = ['belum_bayar' => 'Belum bayar', 'dp' => 'Sudah bayar DP', 'lunas' => 'Lunas'];
    const BADGE = [
        'baru' => 'bg-sky-100 text-sky-800', 'survei_dijadwalkan' => 'bg-indigo-100 text-indigo-800',
        'sudah_diukur' => 'bg-amber-100 text-amber-800', 'menunggu_dp' => 'bg-orange-100 text-orange-800',
        'dp_diterima' => 'bg-lime-100 text-lime-800', 'dijadwalkan' => 'bg-teal-100 text-teal-800',
        'dipasang' => 'bg-cyan-100 text-cyan-800', 'selesai_pasang' => 'bg-fuchsia-100 text-fuchsia-800',
        'selesai' => 'bg-emerald-100 text-emerald-800', 'batal' => 'bg-stone-200 text-stone-600',
    ];
    const PAY_BADGE = ['belum_bayar' => 'bg-red-100 text-red-700', 'dp' => 'bg-amber-100 text-amber-800', 'lunas' => 'bg-emerald-100 text-emerald-800'];

    protected $guarded = [];
    protected $casts = [
        'survey_date' => 'date', 'install_date' => 'date', 'est_finish' => 'date',
        'surveyed_at' => 'datetime', 'billed_at' => 'datetime', 'finished_at' => 'datetime',
        'late_notified' => 'boolean',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function surveyor() { return $this->belongsTo(User::class, 'survey_officer_id'); }
    public function installer() { return $this->belongsTo(User::class, 'install_officer_id'); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function messages() { return $this->hasMany(Message::class)->oldest(); }
    public function payments() { return $this->hasMany(Payment::class)->latest(); }

    public function getStatusLabelAttribute(): string { return self::STATUS[$this->status] ?? $this->status; }
    public function getPaymentLabelAttribute(): string { return self::PAYMENT[$this->payment_status] ?? $this->payment_status; }
    public function getMapsUrlAttribute(): string { return "https://www.google.com/maps?q={$this->lat},{$this->lng}"; }

    public function qtyTotal(): float { return (float) $this->items->sum(fn ($i) => $i->qty); }
    public function baseTotal(): float { return (float) $this->items->sum(fn ($i) => $i->qty * $i->product->base_price); }
    /** total minimum material (batas nego owner) */
    public function minTotal(): float { return (float) $this->items->sum(fn ($i) => $i->qty * $i->product->nego_min_price); }
    public function floor(): float
    {
        return $this->approved_floor !== null ? min($this->minTotal(), (float) $this->approved_floor) : $this->minTotal();
    }
    public function paidTotal(): float { return (float) $this->payments->where('status', 'verified')->sum('amount'); }
    public function remaining(): float { return max(0, (float) $this->grand_total - $this->paidTotal()); }

    public function isLate(): bool
    {
        return $this->est_finish && in_array($this->status, ['dp_diterima', 'dijadwalkan', 'dipasang'], true)
            && $this->est_finish->lt(today());
    }

    public static function makeCode(): string
    {
        do { $c = 'PB-' . date('ymd') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 4)); } while (self::where('code', $c)->exists());
        return $c;
    }

    /** Notifikasi keterlambatan (dipanggil scheduler & saat halaman dibuka) */
    public static function notifyLate(): void
    {
        self::whereIn('status', ['dp_diterima', 'dijadwalkan', 'dipasang'])
            ->whereDate('est_finish', '<', today())->where('late_notified', false)->get()
            ->each(function (self $o) {
                Notice::send($o->user_id, 'Pemasangan melewati estimasi',
                    "Pemasangan pesanan {$o->code} melewati estimasi ({$o->est_finish->format('d M Y')}). Tim akan segera menghubungi Anda.", $o->id);
                Notice::toRole('kantor', 'Pesanan melewati estimasi', "{$o->code} melewati estimasi selesai.", $o->id);
                $o->update(['late_notified' => true]);
            });
    }
}
