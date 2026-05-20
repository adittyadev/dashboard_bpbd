<?php

namespace App\Http\Controllers;

use App\Models\Bencana;
use Illuminate\Http\Request;

class BencanaController extends Controller
{
    public function index()
    {
        $data = Bencana::latest()->get();

        return view('bencana.index', compact('data'));
    }

    public function create()
    {
        return view('bencana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bencana' => 'required',
            'jenis_bencana' => 'required',
        ]);

        Bencana::create([
            'nama_bencana' => $request->nama_bencana,
            'jenis_bencana' => $request->jenis_bencana,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status
        ]);

        return redirect()
            ->route('bencana.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $bencana = Bencana::findOrFail($id);

        return view('bencana.show', compact('bencana'));
    }

    public function edit(string $id)
    {
        $bencana = Bencana::findOrFail($id);

        return view('bencana.edit', compact('bencana'));
    }

    public function update(Request $request, string $id)
    {
        $bencana = Bencana::findOrFail($id);

        $request->validate([
            'nama_bencana' => 'required',
            'jenis_bencana' => 'required',
        ]);

        $bencana->update([
            'nama_bencana' => $request->nama_bencana,
            'jenis_bencana' => $request->jenis_bencana,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status
        ]);

        return redirect()
            ->route('bencana.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $bencana = Bencana::findOrFail($id);

        $bencana->delete();

        return redirect()
            ->route('bencana.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
