<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Outlet;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $pakets = Paket::with('outlet')->paginate(10);
        return view('admin.pakets.index', compact('pakets'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('admin.pakets.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:outlets,id',
            'jenis' => 'required|in:kiloan,selimut,bed_cover,kaos,lain',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
        ]);

        $paket = Paket::create($request->all());

        // Log activity
        $this->logCreate($paket, 'Paket');

        return redirect()->route('admin.pakets.index')
            ->with('success', 'Paket berhasil ditambahkan!');
    }

    public function show(Paket $paket)
    {
        $paket->load('outlet');
        
        // Log activity
        $this->logView($paket, 'Paket');
        
        return view('admin.pakets.show', compact('paket'));
    }

    public function edit(Paket $paket)
    {
        $outlets = Outlet::all();
        return view('admin.pakets.edit', compact('paket', 'outlets'));
    }

    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'id_outlet' => 'required|exists:outlets,id',
            'jenis' => 'required|in:kiloan,selimut,bed_cover,kaos,lain',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
        ]);

        $oldValues = $paket->toArray();
        $paket->update($request->all());

        // Log activity
        $this->logUpdate($paket, 'Paket', $oldValues);

        return redirect()->route('admin.pakets.index')
            ->with('success', 'Paket berhasil diperbarui!');
    }

    public function destroy(Paket $paket)
    {
        // Log activity before deletion
        $this->logDelete($paket, 'Paket');
        
        $paket->delete();

        return redirect()->route('admin.pakets.index')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
