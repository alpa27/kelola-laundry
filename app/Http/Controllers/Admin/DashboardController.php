<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\User;
use App\Models\Paket;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_outlets' => Outlet::count(),
            'total_users' => User::count(),
            'total_pakets' => Paket::count(),
            'total_transaksi' => Transaksi::count(),
            'transaksi_belum_dibayar' => Transaksi::where('dibayar', 'belum_dibayar')->count(),
            'transaksi_selesai' => Transaksi::where('status', 'selesai')->count(),
            'transaksi_proses' => Transaksi::where('status', 'proses')->count(),
            'transaksi_diambil' => Transaksi::where('status', 'diambil')->count(),
            'total_pendapatan' => Transaksi::where('dibayar', 'dibayar')->sum('total'),
        ];

        $recent_transactions = Transaksi::with(['member', 'outlet'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_transactions'));
    }
}
