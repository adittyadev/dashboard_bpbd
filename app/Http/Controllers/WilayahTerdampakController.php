<?php

namespace App\Http\Controllers;

use App\Models\Ancaman;
use App\Models\WilayahTerdampak;
use Illuminate\Http\Request;

class WilayahTerdampakController extends Controller
{
    public function index()
    {
        $wilayahs = WilayahTerdampak::with('ancaman')->get();

        return view('wilayah_terdampak.index', compact('wilayahs'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('wilayah_terdampak.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_wilayah' => 'required',
        ]);

        WilayahTerdampak::create($request->all());

        return redirect()
            ->route('wilayah-terdampak.index')
            ->with('success', 'Data wilayah berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $wilayah = WilayahTerdampak::findOrFail($id);
        $ancamans = Ancaman::all();

        return view('wilayah_terdampak.edit', compact('wilayah', 'ancamans'));
    }

    public function update(Request $request, string $id)
    {
        $wilayah = WilayahTerdampak::findOrFail($id);

        $wilayah->update($request->all());

        return redirect()
            ->route('wilayah-terdampak.index')
            ->with('success', 'Data wilayah berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $wilayah = WilayahTerdampak::findOrFail($id);

        $wilayah->delete();

        return redirect()
            ->route('wilayah-terdampak.index')
            ->with('success', 'Data wilayah berhasil dihapus');
    }
}
