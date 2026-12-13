<?php
namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Analytics
{
    /** Rentang periode dari request: from/to (kustom) atau period harian|mingguan|bulanan. */
    public static function range(Request $r): array
    {
        if ($r->filled('from') || $r->filled('to')) {
            $from = $r->filled('from') ? Carbon::parse($r->from)->startOfDay() : Carbon::create(2000);
            $to = $r->filled('to') ? Carbon::parse($r->to)->endOfDay() : now();
            return [$from, $to, 'Kustom', ($r->from ?: '…').' s/d '.($r->to ?: '…')];
        }
        $p = in_array($r->period, ['mingguan', 'bulanan']) ? $r->period : 'harian';
        $from = match ($p) { 'mingguan' => now()->subDays(6)->startOfDay(), 'bulanan' => now()->subDays(29)->startOfDay(), default => now()->startOfDay() };
        return [$from, now()->endOfDay(), ucfirst($p), $from->format('d/m/Y').' – '.now()->format('d/m/Y')];
    }

    public static function compute(Carbon $from, Carbon $to): array
    {
        $T = config('kulaki.target');
        $orders = Order::with(['items', 'jobs.user'])->where('payment_status', 'berhasil')->whereBetween('created_at', [$from, $to])->orderBy('created_at')->get();
        $jobs = $orders->flatMap->jobs;
        $done = $jobs->where('status', 'selesai')->filter(fn ($j) => $j->started_at && $j->finished_at);
        $avg = fn ($c) => $c->count() ? round($c->avg(), 1) : null;
        $prod = $avg($done->map->minutes);
        $handed = $orders->filter->handed_over_at;
        $total = $avg($handed->map(fn ($o) => $o->created_at->diffInSeconds($o->handed_over_at) / 60));
        $days = max(1, $orders->groupBy(fn ($o) => $o->created_at->toDateString())->count());
        $cap = $days * 2 * config('kulaki.shift_minutes');
        $util = fn ($k) => $done->where('kitchen', $k)->count() ? min(100, round($done->where('kitchen', $k)->sum->minutes / $cap * 100)) : 0;
        $cooks = $done->groupBy(fn ($j) => $j->user?->name ?? '-');
        $perCook = $done->count() && $cooks->count() ? round($done->count() / $cooks->count(), 1) : null;
        $kpi = fn ($id, $name, $val, $unit, $tg, $up) => ['id' => $id, 'name' => $name, 'value' => $val, 'unit' => $unit, 'target' => ($up ? '≥ ' : '≤ ').$tg, 'ok' => $val === null ? null : ($up ? $val >= $tg : $val <= $tg)];
        $sold = $orders->flatMap->items->groupBy('name')->map->sum('qty')->sortDesc();
        $hours = $orders->groupBy(fn ($o) => $o->created_at->format('H:00'))->map->count()->sortKeys();
        $trend = $done->groupBy(fn ($j) => $j->started_at->format('d/m'))->map(fn ($g) => round($g->avg('minutes'), 1));
        $status = $orders->groupBy(fn ($o) => $o->status)->map->count();
        $mixed = $orders->filter(fn ($o) => $o->jobs->count() > 1)->count();
        return [
            'orders' => $orders, 'jobs' => $jobs, 'count' => $orders->count(), 'status' => $status, 'mixed' => $mixed,
            'kpis' => [
                $kpi('KPI1', 'Rata-rata waktu produksi', $prod, 'menit', $T['prod_minutes'], false),
                $kpi('KPI2', 'Utilisasi Dapur 1', $done->count() ? $util(1) : null, '%', $T['util_percent'], true),
                $kpi('KPI3', 'Utilisasi Dapur 2', $done->count() ? $util(2) : null, '%', $T['util_percent'], true),
                $kpi('KPI4', 'Produktivitas staf dapur', $perCook, 'pekerjaan/koki', $T['jobs_per_cook'], true),
                $kpi('KPI5', 'Rata-rata waktu total pesanan', $total, 'menit', $T['total_minutes'], false),
            ],
            'util' => [1 => $util(1), 2 => $util(2)], 'target' => $T,
            'perKitchen' => [1 => $jobs->where('kitchen', 1)->count(), 2 => $jobs->where('kitchen', 2)->count()],
            'hours' => $hours, 'trend' => $trend, 'sold' => $sold->take(8), 'soldAll' => $sold,
            'cooks' => $cooks->map(fn ($g) => ['n' => $g->count(), 'avg' => round($g->avg('minutes'), 1)]),
        ];
    }

    /** Teks analisis berbasis data aktual (dipakai di PDF). */
    public static function narrative(array $d, string $label): string
    {
        if (!$d['count']) return "Tidak ada pesanan berbayar pada periode $label, sehingga data tidak cukup untuk menarik kesimpulan.";
        $t = ["Pada periode $label tercatat {$d['count']} pesanan berbayar, {$d['mixed']} di antaranya lintas dapur (Dapur 1: {$d['perKitchen'][1]} pekerjaan, Dapur 2: {$d['perKitchen'][2]} pekerjaan)."];
        if ($d['sold']->count()) $t[] = 'Produk terlaris: '.$d['sold']->keys()->first().' ('.$d['sold']->first().' porsi).';
        if ($d['hours']->count()) $t[] = 'Jam tersibuk: '.$d['hours']->sortDesc()->keys()->first().' WIB ('.$d['hours']->max().' pesanan).';
        foreach ($d['kpis'] as $k) $t[] = $k['value'] === null ? "{$k['id']} {$k['name']}: data belum tersedia." : "{$k['id']} {$k['name']} = {$k['value']} {$k['unit']} (target {$k['target']}): ".($k['ok'] ? 'tercapai.' : 'belum tercapai.');
        $t[] = 'Catatan: target KPI mengikuti konfigurasi aplikasi (config/kulaki.php) dan harus disesuaikan dengan master KPI yang disetujui.';
        return implode(' ', $t);
    }
}
