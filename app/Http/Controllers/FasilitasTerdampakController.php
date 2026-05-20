<?php

namespace App\Http\Controllers;

use App\Models\Ancaman;
use App\Models\FasilitasTerdampak;
use Illuminate\Http\Request;

class FasilitasTerdampakController extends Controller
{
    public function index()
    {
        $data = FasilitasTerdampak::with('ancaman')
            ->latest()
            ->get();

        return view('fasilitas_terdampak.index', compact('data'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('fasilitas_terdampak.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'kategori' => 'required',
            'nama_wilayah' => 'required',
            'jumlah' => 'required|numeric',
        ]);

        FasilitasTerdampak::create($request->all());

        return redirect()
            ->route('fasilitas-terdampak.index')
            ->with('success', 'Data fasilitas terdampak berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $fasilitasTerdampak = FasilitasTerdampak::findOrFail($id);

        $ancamans = Ancaman::all();

        return view('fasilitas_terdampak.edit', compact(
            'fasilitasTerdampak',
            'ancamans'
        ));
    }

    public function update(Request $request, string $id)
    {
        $fasilitasTerdampak = FasilitasTerdampak::findOrFail($id);

        $request->validate([
            'ancaman_id' => 'required',
            'kategori' => 'required',
            'nama_wilayah' => 'required',
            'jumlah' => 'required|numeric',
        ]);

        $fasilitasTerdampak->update($request->all());

        return redirect()
            ->route('fasilitas-terdampak.index')
            ->with('success', 'Data fasilitas terdampak berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $fasilitasTerdampak = FasilitasTerdampak::findOrFail($id);

        $fasilitasTerdampak->delete();

        return redirect()
            ->route('fasilitas-terdampak.index')
            ->with('success', 'Data fasilitas terdampak berhasil dihapus');
    }
}