<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Outlet;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_outlets' => Outlet::count(),
            'total_transaksi_bulan_ini' => Transaksi::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'total_pendapatan_bulan_ini' => Transaksi::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('dibayar', 'dibayar')
                ->sum('total') ?? 0,
            'total_paket' => Paket::count(),
        ];

        // Pendapatan per outlet
        $pendapatan_per_outlet = Outlet::leftJoin('transaksis', 'outlets.id', '=', 'transaksis.id_outlet')
            ->where('transaksis.dibayar', 'dibayar')
            ->whereMonth('transaksis.created_at', now()->month)
            ->whereYear('transaksis.created_at', now()->year)
            ->select('outlets.nama', DB::raw('COALESCE(SUM(transaksis.total), 0) as total'))
            ->groupBy('outlets.id', 'outlets.nama')
            ->get();

        $recent_transactions = Transaksi::with(['member', 'outlet'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('owner.dashboard', compact('stats', 'pendapatan_per_outlet', 'recent_transactions'));
    }
}
