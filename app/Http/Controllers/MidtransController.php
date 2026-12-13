<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, Order};
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notification(Request $r, MidtransService $mt)
    {
        $p = $r->all();
        if (!$mt->validSignature($p)) { ActivityLog::record('Webhook Midtrans ditolak (signature tidak valid)', $p['order_id'] ?? null); return response()->json(['message' => 'invalid signature'], 403); }
        $o = Order::with('items')->where('order_no', $p['order_id'] ?? '')->first();
        if (!$o || (string) $o->total !== (string) intval($p['gross_amount'] ?? 0)) return response()->json(['message' => 'not found'], 404);
        $mt->apply($o, $p);
        ActivityLog::record('Notifikasi Midtrans', $o->order_no, $p['transaction_status'] ?? null);
        return response()->json(['ok' => true]);
    }
}
