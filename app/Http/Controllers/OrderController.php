<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, Order, Product};
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->orderBy('id')->get(['id', 'name', 'category', 'price', 'kitchen']);
        return view('kasir.order', compact('products'));
    }

    /** Harga selalu diambil dari database, bukan dari klien. */
    public function store(Request $r, MidtransService $mt)
    {
        $d = $r->validate([
            'items' => 'required|array|min:1', 'items.*.id' => 'required|integer|exists:products,id', 'items.*.qty' => 'required|integer|min:1|max:99',
            'method' => 'required|in:tunai,qris,transfer', 'cash' => 'nullable|integer|min:0', 'note' => 'nullable|string|max:500',
        ]);
        $qty = collect($d['items'])->groupBy('id')->map->sum('qty');
        $products = Product::whereIn('id', $qty->keys())->where('is_active', true)->get();
        if ($products->count() !== $qty->count() || $products->contains(fn ($p) => !$p->kitchen))
            return response()->json(['message' => 'Ada menu yang nonaktif atau belum memiliki dapur tujuan.'], 422);
        $total = $products->sum(fn ($p) => $p->price * $qty[$p->id]);
        if ($d['method'] === 'tunai' && ($d['cash'] ?? 0) < $total) return response()->json(['message' => 'Uang diterima kurang dari total.'], 422);

        $order = DB::transaction(function () use ($d, $products, $qty, $total) {
            $n = Order::whereDate('created_at', today())->lockForUpdate()->count() + 1;
            $o = Order::create(['order_no' => 'KL-'.now()->format('ymd').'-'.str_pad($n, 3, '0', STR_PAD_LEFT), 'note' => $d['note'] ?? null, 'total' => $total,
                'payment_method' => $d['method'], 'cash_received' => $d['method'] === 'tunai' ? $d['cash'] : null, 'created_by' => auth()->id()]);
            foreach ($products as $p) $o->items()->create(['product_id' => $p->id, 'name' => $p->name, 'qty' => $qty[$p->id], 'price' => $p->price, 'kitchen' => $p->kitchen]);
            return $o;
        });
        ActivityLog::record('Pesanan dibuat', $order->order_no, $order->payment_method.' '.$order->total);
        if ($d['method'] === 'tunai') $order->load('items')->markPaid();
        if ($d['method'] === 'qris') { try { $order->update(['qr_url' => $mt->chargeQris($order)]); } catch (\Throwable $e) { report($e); } }
        return response()->json(['url' => route('kasir.show', $order)]);
    }

    public function history(Request $r, bool $readonly = false)
    {
        $q = Order::with(['items', 'jobs'])->latest();
        if ($r->filled('q')) $q->where('order_no', 'like', '%'.$r->q.'%');
        if ($r->filled('from')) $q->whereDate('created_at', '>=', $r->from);
        if ($r->filled('to')) $q->whereDate('created_at', '<=', $r->to);
        $orders = $q->paginate(20)->withQueryString();
        if ($r->filled('status')) $orders->setCollection($orders->getCollection()->filter(fn ($o) => $o->status === $r->status)->values());
        return view('kasir.history', compact('orders', 'readonly'));
    }
    public function monitor(Request $r) { return $this->history($r, true); }

    public function show(Order $order, bool $readonly = false)
    {
        $order->load(['items', 'jobs.user']);
        return view('kasir.show', compact('order', 'readonly'));
    }
    public function monitorShow(Order $order) { return $this->show($order, true); }

    public function checkQris(Order $order, MidtransService $mt)
    {
        abort_unless($order->payment_method === 'qris' && $order->payment_status === 'menunggu', 422);
        $mt->apply($order->load('items'), $mt->status($order));
        return back()->with('ok', 'Status pembayaran diperbarui dari Midtrans.');
    }

    /** Aturan verifikasi transfer belum final (lihat PRD §15); saat ini diverifikasi manual oleh Kasir dan dicatat di log. */
    public function verifyTransfer(Order $order)
    {
        abort_unless($order->payment_method === 'transfer' && $order->payment_status === 'menunggu', 422);
        $order->load('items')->markPaid();
        return back()->with('ok', 'Transfer diverifikasi manual.');
    }

    public function handover(Request $r, Order $order)
    {
        $order->load(['items', 'jobs']);
        abort_unless($order->status === 'selesai', 422, 'Pesanan belum selesai di semua dapur.');
        $r->validate(['checked' => 'required|array|size:'.$order->items->count()], ['checked.*' => 'Centang seluruh item sebelum menyerahkan.']);
        $order->update(['handed_over_at' => now(), 'handed_over_by' => auth()->id()]);
        ActivityLog::record('Pesanan diserahkan', $order->order_no);
        return redirect()->route('kasir.show', $order)->with('ok', 'Pesanan diserahkan.');
    }
}
