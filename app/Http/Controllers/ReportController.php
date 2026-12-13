<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\Analytics;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function data(Request $r) { [$f, $t, $name, $label] = Analytics::range($r); return [Analytics::compute($f, $t), $name, $label]; }

    public function dashboard(Request $r) { [$d, $name, $label] = $this->data($r); return view('dashboard', compact('d', 'name', 'label')); }
    public function report(Request $r) { [$d, $name, $label] = $this->data($r); return view('report', compact('d', 'name', 'label')); }

    public function csv(Request $r)
    {
        [$d, $name] = $this->data($r);
        ActivityLog::record('Ekspor laporan CSV', $name);
        return response()->streamDownload(function () use ($d) {
            $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['No Pesanan', 'Tanggal', 'Waktu Masuk', 'Dapur', 'Karyawan', 'Mulai', 'Selesai', 'Menit Produksi', 'Menit Total', 'Status Pesanan']);
            foreach ($d['orders'] as $ord) foreach ($ord->jobs as $j)
                fputcsv($o, [$ord->order_no, $ord->created_at->format('d/m/Y'), $ord->created_at->format('H:i'), 'Dapur '.$j->kitchen, $j->user?->name, $j->started_at?->format('H:i'), $j->finished_at?->format('H:i'), $j->minutes,
                    $ord->handed_over_at ? round($ord->created_at->diffInSeconds($ord->handed_over_at) / 60, 1) : '', $ord->status_label]);
            fclose($o);
        }, 'laporan-kulaki-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $r)
    {
        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class))
            return back()->withErrors(['pdf' => 'Paket PDF belum terpasang. Jalankan: composer require barryvdh/laravel-dompdf']);
        [$d, $name, $label] = $this->data($r);
        ActivityLog::record('Ekspor laporan PDF', $name);
        $text = \App\Services\Analytics::narrative($d, $label);
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('report_pdf', compact('d', 'name', 'label', 'text'))->download('laporan-kulaki-'.now()->format('Ymd-His').'.pdf');
    }
}
