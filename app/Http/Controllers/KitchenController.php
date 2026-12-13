<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, KitchenJob, User};
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    private function board(int $k)
    {
        $jobs = KitchenJob::with(['order.jobs', 'user'])->where('kitchen', $k)->whereHas('order', fn ($q) => $q->where('payment_status', 'berhasil'))->orderBy('created_at')->get();
        return [
            'menunggu' => $jobs->where('status', 'menunggu'), 'diproses' => $jobs->where('status', 'diproses'),
            'selesai' => $jobs->where('status', 'selesai')->sortByDesc('finished_at')->take(8),
        ];
    }
    private function history(Request $r, int $k)
    {
        $q = KitchenJob::with(['order', 'user'])->where('kitchen', $k)->where('status', 'selesai')->latest('finished_at');
        if ($r->filled('q')) $q->whereHas('order', fn ($x) => $x->where('order_no', 'like', '%'.$r->q.'%'));
        if ($r->filled('from')) $q->whereDate('finished_at', '>=', $r->from);
        if ($r->filled('to')) $q->whereDate('finished_at', '<=', $r->to);
        return $q->paginate(20)->withQueryString();
    }

    public function queue() { $k = (int) auth()->user()->kitchen; return view('kitchen.queue', ['k' => $k, 'board' => $this->board($k), 'readonly' => false, 'history' => null]); }
    public function myHistory(Request $r) { $k = (int) auth()->user()->kitchen; return view('kitchen.history', ['k' => $k, 'history' => $this->history($r, $k)]); }

    /** Monitoring Manager/Owner & Superadmin: read-only. */
    public function monitor(Request $r)
    {
        $k = $r->query('dapur') == 2 ? 2 : 1;
        return view('kitchen.queue', ['k' => $k, 'board' => $this->board($k), 'readonly' => true, 'history' => null]);
    }

    public function start(KitchenJob $job)
    {
        abort_unless($job->kitchen == auth()->user()->kitchen && $job->status === 'menunggu' && $job->order->payment_status === 'berhasil', 403);
        $job->update(['status' => 'diproses', 'started_at' => now(), 'user_id' => auth()->id()]);
        ActivityLog::record('Pekerjaan Dapur '.$job->kitchen.' dimulai', $job->order->order_no);
        return back();
    }
    public function finish(KitchenJob $job)
    {
        abort_unless($job->kitchen == auth()->user()->kitchen && $job->status === 'diproses', 403);
        $job->update(['status' => 'selesai', 'finished_at' => now()]);
        ActivityLog::record('Pekerjaan Dapur '.$job->kitchen.' selesai', $job->order->order_no);
        return back();
    }
}
