<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Outlet;
use App\Models\Paket;
use App\Models\Member;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    use LogsActivity;
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $outlet_id = $request->get('outlet_id');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        // Set default dates if not provided
        if (!$start_date) {
            $start_date = now()->startOfMonth()->format('Y-m-d');
        }
        if (!$end_date) {
            $end_date = now()->endOfMonth()->format('Y-m-d');
        }

        $outlets = Outlet::all();
        
        // Query transactions based on filters
        $query = Transaksi::with(['member', 'outlet', 'detailTransaksi.paket']);

        if ($outlet_id) {
            $query->where('id_outlet', $outlet_id);
        }

        if ($start_date && $end_date) {
            $query->whereBetween('created_at', [$start_date, $end_date]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $stats = $this->getReportStats($outlet_id, $start_date, $end_date);

        return view('reports.index', compact('transactions', 'outlets', 'stats', 'filter', 'outlet_id', 'start_date', 'end_date'));
    }

    private function getReportStats($outlet_id = null, $start_date = null, $end_date = null)
    {
        $query = Transaksi::query();

        if ($outlet_id) {
            $query->where('id_outlet', $outlet_id);
        }

        if ($start_date && $end_date) {
            $query->whereBetween('created_at', [$start_date, $end_date]);
        }

        $total_transaksi = $query->count();
        $total_pendapatan = $query->where('dibayar', 'dibayar')->sum('total') ?? 0;
        $transaksi_belum_dibayar = $query->where('dibayar', 'belum_dibayar')->count();
        $transaksi_selesai = $query->where('status', 'selesai')->count();

        return [
            'total_transaksi' => $total_transaksi,
            'total_pendapatan' => $total_pendapatan,
            'transaksi_belum_dibayar' => $transaksi_belum_dibayar,
            'transaksi_selesai' => $transaksi_selesai,
        ];
    }

    public function export(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $outlet_id = $request->get('outlet_id');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        // Set default dates if not provided
        if (!$start_date) {
            $start_date = now()->startOfMonth()->format('Y-m-d');
        }
        if (!$end_date) {
            $end_date = now()->endOfMonth()->format('Y-m-d');
        }

        $query = Transaksi::with(['member', 'outlet', 'detailTransaksi.paket']);

        if ($outlet_id) {
            $query->where('id_outlet', $outlet_id);
        }

        if ($start_date && $end_date) {
            $query->whereBetween('created_at', [$start_date, $end_date]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        $stats = $this->getReportStats($outlet_id, $start_date, $end_date);

        // Generate CSV content
        $csvContent = "Laporan Transaksi Laundry\n";
        $csvContent .= "Periode: " . Carbon::parse($start_date)->format('d/m/Y') . " - " . Carbon::parse($end_date)->format('d/m/Y') . "\n\n";
        
        $csvContent .= "No,Invoice,Member,Outlet,Tanggal,Status,Dibayar,Total\n";
        
        foreach ($transactions as $index => $transaction) {
            $csvContent .= ($index + 1) . ",";
            $csvContent .= $transaction->kode_invoice . ",";
            $csvContent .= $transaction->member->nama . ",";
            $csvContent .= $transaction->outlet->nama . ",";
            $csvContent .= Carbon::parse($transaction->created_at)->format('d/m/Y H:i') . ",";
            $csvContent .= ucfirst($transaction->status) . ",";
            $csvContent .= ucfirst(str_replace('_', ' ', $transaction->dibayar)) . ",";
            $csvContent .= "Rp " . number_format($transaction->total ?? 0, 0, ',', '.') . "\n";
        }

        $csvContent .= "\n\nRINGKASAN:\n";
        $csvContent .= "Total Transaksi," . $stats['total_transaksi'] . "\n";
        $csvContent .= "Total Pendapatan,Rp " . number_format($stats['total_pendapatan'], 0, ',', '.') . "\n";
        $csvContent .= "Belum Dibayar," . $stats['transaksi_belum_dibayar'] . "\n";
        $csvContent .= "Transaksi Selesai," . $stats['transaksi_selesai'] . "\n";

        $filename = 'laporan_transaksi_' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv';

        // Log activity
        $this->logActivity(
            'export',
            'Export CSV Laporan',
            'Mengekspor laporan transaksi ke format CSV',
            null,
            null,
            ['filename' => $filename, 'total_records' => $transactions->count()]
        );

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function exportPdf(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $outlet_id = $request->get('outlet_id');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        // Set default dates if not provided
        if (!$start_date) {
            $start_date = now()->startOfMonth()->format('Y-m-d');
        }
        if (!$end_date) {
            $end_date = now()->endOfMonth()->format('Y-m-d');
        }

        $query = Transaksi::with(['member', 'outlet', 'detailTransaksi.paket']);

        if ($outlet_id) {
            $query->where('id_outlet', $outlet_id);
        }

        if ($start_date && $end_date) {
            $query->whereBetween('created_at', [$start_date, $end_date]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        $stats = $this->getReportStats($outlet_id, $start_date, $end_date);
        
        // Get outlet name if filtered
        $outlet_name = null;
        if ($outlet_id) {
            $outlet = Outlet::find($outlet_id);
            $outlet_name = $outlet ? $outlet->nama : 'Semua Outlet';
        } else {
            $outlet_name = 'Semua Outlet';
        }

        $data = [
            'transactions' => $transactions,
            'stats' => $stats,
            'start_date' => Carbon::parse($start_date)->format('d/m/Y'),
            'end_date' => Carbon::parse($end_date)->format('d/m/Y'),
            'outlet_name' => $outlet_name,
            'generated_at' => Carbon::now()->format('d/m/Y H:i:s'),
        ];

        $pdf = Pdf::loadView('reports.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'laporan_transaksi_' . Carbon::now()->format('Y-m-d_H-i-s') . '.pdf';
        
        // Log activity
        $this->logActivity(
            'export',
            'Export PDF Laporan',
            'Mengekspor laporan transaksi ke format PDF',
            null,
            null,
            ['filename' => $filename, 'total_records' => $transactions->count()]
        );
        
        return $pdf->download($filename);
    }
}
