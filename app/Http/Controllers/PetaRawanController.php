<?php

namespace App\Http\Controllers;

use App\Models\PetaRawan;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class PetaRawanController extends Controller
{
    public function index()
    {
        $petas = PetaRawan::with('ancaman')->get();

        return view('peta_rawan.index', compact('petas'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('peta_rawan.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_lokasi' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        PetaRawan::create($request->all());

        return redirect()
            ->route('peta-rawan.index')
            ->with('success', 'Data peta berhasil ditambahkan');
    }

    public function edit($ancaman_id, $id)
    {
        $peta = PetaRawan::findOrFail($id);
        $ancamans = Ancaman::all();

        return view('peta_rawan.edit', compact('peta', 'ancamans'));
    }

    public function update(Request $request, $ancaman_id, $id)
    {
        $peta = PetaRawan::findOrFail($id);

        $peta->update($request->all());

        return redirect()
            ->route('peta-rawan.index')
            ->with('success', 'Data peta berhasil diupdate');
    }

    public function destroy($ancaman_id, $id)
    {
        $peta = PetaRawan::findOrFail($id);

        $peta->delete();

        return redirect()
            ->route('peta-rawan.index')
            ->with('success', 'Data peta berhasil dihapus');
    }

    public function show($id)
    {
        $ancaman = Ancaman::findOrFail($id);

        $petaRawans = PetaRawan::where('ancaman_id', $id)->get();

        return view('peta_rawan.show', compact('ancaman', 'petaRawans'));
    }
}
