<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use App\Traits\LogsActivity;

class MemberController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $members = Member::paginate(10);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        $member = Member::create($request->all());

        // Log activity
        $this->logCreate($member, 'Member');

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil ditambahkan!');
    }

    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        $oldValues = $member->toArray();
        $member->update($request->all());

        // Log activity
        $this->logUpdate($member, 'Member', $oldValues);

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil diperbarui!');
    }

    public function destroy(Member $member)
    {
        // Log activity before deletion
        $this->logDelete($member, 'Member');

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil dihapus!');
    }
}
