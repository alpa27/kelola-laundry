<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Member;
use App\Models\Paket;
use App\Models\DetailTransaksi;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $transaksis = Transaksi::with(['member', 'outlet', 'detailTransaksi.paket'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $members = Member::all();
        $pakets = Paket::where('id_outlet', Auth::user()->id_outlet)->get();
        
        return view('transaksi.create', compact('members', 'pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_member' => 'required|exists:members,id',
            'pakets' => 'required|array|min:1',
            'pakets.*.id_paket' => 'required|exists:pakets,id',
            'pakets.*.qty' => 'required|integer|min:1',
            'pakets.*.keterangan' => 'nullable|string',
            'biaya_tambahan' => 'nullable|integer|min:0',
            'diskon' => 'nullable|integer|min:0',
            'pajak' => 'nullable|integer|min:0',
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:dibayar,belum_dibayar',
        ]);

        // Generate kode invoice
        $kode_invoice = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        // Hitung total
        $total = 0;
        foreach ($request->pakets as $paketData) {
            $paket = Paket::find($paketData['id_paket']);
            $total += $paket->harga * $paketData['qty'];
        }
        $total += $request->biaya_tambahan ?? 0;
        $total -= $request->diskon ?? 0;
        $total += $request->pajak ?? 0;

        // Buat transaksi
        $transaksi = Transaksi::create([
            'id_outlet' => Auth::user()->id_outlet,
            'kode_invoice' => $kode_invoice,
            'id_member' => $request->id_member,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(3),
            'tgl_bayar' => $request->dibayar == 'dibayar' ? now() : null,
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
            'status' => $request->status,
            'dibayar' => $request->dibayar,
            'id_user' => Auth::id(),
            'total' => $total,
        ]);

        // Buat detail transaksi
        foreach ($request->pakets as $paketData) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_paket' => $paketData['id_paket'],
                'qty' => $paketData['qty'],
                'keterangan' => $paketData['keterangan'],
            ]);
        }

        // Log activity
        $this->logCreate($transaksi, 'Transaksi');

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibuat dengan invoice: ' . $kode_invoice);
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['member', 'outlet', 'detailTransaksi.paket']);
        
        // Log activity
        $this->logView($transaksi, 'Transaksi');
        
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $members = Member::all();
        $pakets = Paket::where('id_outlet', Auth::user()->id_outlet)->get();
        $transaksi->load('detailTransaksi.paket');
        
        return view('transaksi.edit', compact('transaksi', 'members', 'pakets'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:dibayar,belum_dibayar',
        ]);

        $oldValues = $transaksi->toArray();
        $data = $request->only(['status', 'dibayar']);
        
        if ($request->dibayar == 'dibayar' && !$transaksi->tgl_bayar) {
            $data['tgl_bayar'] = now();
        }

        $transaksi->update($data);

        // Log activity
        $this->logUpdate($transaksi, 'Transaksi', $oldValues);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaksi $transaksi)
    {
        // Log activity before deletion
        $this->logDelete($transaksi, 'Transaksi');
        
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    public function generateStruk(Transaksi $transaksi)
    {
        $transaksi->load(['member', 'outlet', 'detailTransaksi.paket']);
        
        // Log activity
        $this->logActivity(
            'export',
            'Cetak Struk Transaksi',
            'Mencetak struk transaksi: ' . $transaksi->kode_invoice,
            $transaksi
        );

        $data = [
            'transaksi' => $transaksi,
            'outlet' => $transaksi->outlet,
            'member' => $transaksi->member,
            'detail_transaksi' => $transaksi->detailTransaksi,
            'generated_at' => Carbon::now()->format('d/m/Y H:i:s'),
        ];

        $pdf = Pdf::loadView('transaksi.struk', $data);
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'struk_' . $transaksi->kode_invoice . '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }
}
