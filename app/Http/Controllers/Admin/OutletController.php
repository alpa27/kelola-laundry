<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $outlets = Outlet::paginate(10);
        return view('admin.outlets.index', compact('outlets'));
    }

    public function create()
    {
        return view('admin.outlets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
        ]);

        $outlet = Outlet::create($request->all());

        // Log activity
        $this->logCreate($outlet, 'Outlet');

        return redirect()->route('admin.outlets.index')
            ->with('success', 'Outlet berhasil ditambahkan!');
    }

    public function show(Outlet $outlet)
    {
        // Log activity
        $this->logView($outlet, 'Outlet');
        
        return view('admin.outlets.show', compact('outlet'));
    }

    public function edit(Outlet $outlet)
    {
        return view('admin.outlets.edit', compact('outlet'));
    }

    public function update(Request $request, Outlet $outlet)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
        ]);

        $oldValues = $outlet->toArray();
        $outlet->update($request->all());

        // Log activity
        $this->logUpdate($outlet, 'Outlet', $oldValues);

        return redirect()->route('admin.outlets.index')
            ->with('success', 'Outlet berhasil diperbarui!');
    }

    public function destroy(Outlet $outlet)
    {
        // Log activity before deletion
        $this->logDelete($outlet, 'Outlet');
        
        $outlet->delete();

        return redirect()->route('admin.outlets.index')
            ->with('success', 'Outlet berhasil dihapus!');
    }
}
