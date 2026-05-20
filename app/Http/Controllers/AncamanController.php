<?php

namespace App\Http\Controllers;

use App\Models\Ancaman;
use App\Models\Bencana;
use Illuminate\Http\Request;

class AncamanController extends Controller
{
    public function index()
    {
        $ancamans = Ancaman::with('bencana')->latest()->get();

        return view('ancaman.index', compact('ancamans'));
    }

    public function create()
    {
        $bencanas = Bencana::all();

        return view('ancaman.create', compact('bencanas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bencana_id' => 'required',
            'nama_ancaman' => 'required',
        ]);

        Ancaman::create($request->all());

        return redirect()
            ->route('ancaman.index')
            ->with('success', 'Data ancaman berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $ancaman = Ancaman::with('bencana')->findOrFail($id);

        return view('ancaman.show', compact('ancaman'));
    }

    public function edit(string $id)
    {
        $ancaman = Ancaman::findOrFail($id);
        $bencanas = Bencana::all();

        return view('ancaman.edit', compact('ancaman', 'bencanas'));
    }

    public function update(Request $request, string $id)
    {
        $ancaman = Ancaman::findOrFail($id);

        $request->validate([
            'bencana_id' => 'required',
            'nama_ancaman' => 'required',
        ]);

        $ancaman->update($request->all());

        return redirect()
            ->route('ancaman.index')
            ->with('success', 'Data ancaman berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $ancaman = Ancaman::findOrFail($id);

        $ancaman->delete();

        return redirect()
            ->route('ancaman.index')
            ->with('success', 'Data ancaman berhasil dihapus');
    }
}
