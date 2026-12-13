<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $guarded = [];
    protected $casts = ['handed_over_at' => 'datetime'];
    const LABEL = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'diserahkan' => 'Diserahkan'];
    const PAY = ['menunggu' => 'Menunggu Pembayaran', 'berhasil' => 'Berhasil', 'gagal' => 'Gagal', 'kedaluwarsa' => 'Kedaluwarsa'];

    public function items() { return $this->hasMany(OrderItem::class); }
    public function jobs() { return $this->hasMany(KitchenJob::class); }
    public function cashier() { return $this->belongsTo(User::class, 'created_by'); }

    /** Status induk dihitung dari status pekerjaan dapur. */
    public function getStatusAttribute(): string
    {
        if ($this->payment_status !== 'berhasil') return 'menunggu_pembayaran';
        if ($this->handed_over_at) return 'diserahkan';
        $j = $this->jobs;
        if ($j->isEmpty() || $j->every(fn ($x) => $x->status === 'menunggu')) return 'menunggu';
        return $j->every(fn ($x) => $x->status === 'selesai') ? 'selesai' : 'diproses';
    }
    public function getStatusLabelAttribute() { return self::LABEL[$this->status]; }
    public function getPayLabelAttribute() { return self::PAY[$this->payment_status]; }

    /** Dipanggil hanya setelah pembayaran terverifikasi (tunai, webhook Midtrans valid, atau verifikasi manual transfer). */
    public function markPaid(): void
    {
        if ($this->payment_status === 'berhasil') return;
        DB::transaction(function () {
            $this->update(['payment_status' => 'berhasil']);
            foreach ($this->items->whereNotNull('kitchen')->pluck('kitchen')->unique() as $k)
                KitchenJob::firstOrCreate(['order_id' => $this->id, 'kitchen' => $k], ['status' => 'menunggu']);
        });
        ActivityLog::record('Pembayaran berhasil', $this->order_no, $this->payment_method);
    }
}
