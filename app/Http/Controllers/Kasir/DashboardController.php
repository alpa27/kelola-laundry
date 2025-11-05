<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $outlet_id = Auth::user()->id_outlet;
        
        $stats = [
            'total_transaksi_hari_ini' => Transaksi::where('id_outlet', $outlet_id)
                ->whereDate('created_at', today())
                ->count(),
            'total_member' => Member::count(),
            'transaksi_belum_dibayar' => Transaksi::where('id_outlet', $outlet_id)
                ->where('dibayar', 'belum_dibayar')
                ->count(),
            'transaksi_proses' => Transaksi::where('id_outlet', $outlet_id)
                ->where('status', 'proses')
                ->count(),
        ];

        $recent_transactions = Transaksi::with(['member'])
            ->where('id_outlet', $outlet_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('kasir.dashboard', compact('stats', 'recent_transactions'));
    }
}
