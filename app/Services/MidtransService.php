<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    private function base(): string { return config('midtrans.is_production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com'; }
    private function http() { return Http::withBasicAuth((string) config('midtrans.server_key'), '')->acceptJson()->timeout(15); }

    /** Membuat transaksi QRIS (Core API). Secret key hanya dipakai di server. */
    public function chargeQris(Order $o): ?string
    {
        $r = $this->http()->post($this->base().'/v2/charge', [
            'payment_type' => 'qris',
            'transaction_details' => ['order_id' => $o->order_no, 'gross_amount' => $o->total],
            'qris' => ['acquirer' => 'gopay'],
        ])->json();
        foreach ($r['actions'] ?? [] as $a) if (($a['name'] ?? '') === 'generate-qr-code') return $a['url'];
        return null;
    }
    public function status(Order $o): array { return $this->http()->get($this->base().'/v2/'.$o->order_no.'/status')->json() ?? []; }

    public function validSignature(array $p): bool
    {
        $calc = hash('sha512', ($p['order_id'] ?? '').($p['status_code'] ?? '').($p['gross_amount'] ?? '').config('midtrans.server_key'));
        return hash_equals($calc, $p['signature_key'] ?? '');
    }
    /** Terapkan status Midtrans ke pesanan. */
    public function apply(Order $o, array $p): void
    {
        $s = $p['transaction_status'] ?? '';
        if (in_array($s, ['settlement', 'capture'])) $o->markPaid();
        elseif ($s === 'expire' && $o->payment_status === 'menunggu') $o->update(['payment_status' => 'kedaluwarsa']);
        elseif (in_array($s, ['deny', 'cancel', 'failure']) && $o->payment_status === 'menunggu') $o->update(['payment_status' => 'gagal']);
    }
}
