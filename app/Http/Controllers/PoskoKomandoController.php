<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PoskoKomando;
use App\Models\Ancaman;

class PoskoKomandoController extends Controller
{
    public function index(Request $request)
    {
        $ancaman_id = $request->ancaman_id;

        $query = PoskoKomando::with('ancaman');

        // Filter berdasarkan ancaman
        if ($ancaman_id) {
            $query->where('ancaman_id', $ancaman_id);
        }

        $data = $query->get();

        // Ambil data ancaman untuk dropdown
        $ancamans = Ancaman::all();

        return view('posko_komando.index', compact(
            'data',
            'ancamans',
            'ancaman_id'
        ));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('posko_komando.create', compact('ancamans'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'ancaman_id' => 'required',
        'nama_posko' => 'required|string|max:255',
        'jenis_posko' => 'nullable|string|max:100',
        'latitude' => 'nullable|string',
        'longitude' => 'nullable|string',
        'alamat' => 'nullable|string',
    ]);

    PoskoKomando::create($validated);

    return redirect()
        ->route('posko-komando.index')
        ->with('success', 'Posko Komando berhasil ditambahkan');
}

public function show($ancaman_id)
{
    $poskoKomando = PoskoKomando::where('ancaman_id', $ancaman_id)->get();

    return view('posko_komando.show', compact('poskoKomando'));
}

    public function edit($id)
    {
        $poskoKomando = PoskoKomando::findOrFail($id);

        $ancamans = Ancaman::all();

        return view('posko_komando.edit', compact(
            'poskoKomando',
            'ancamans'
        ));
    }

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'ancaman_id' => 'required',
        'nama_posko' => 'required|string|max:255',
        'jenis_posko' => 'nullable|string|max:100',
        'latitude' => 'nullable|string',
        'longitude' => 'nullable|string',
        'alamat' => 'nullable|string',
    ]);

    $poskoKomando = PoskoKomando::findOrFail($id);

    $poskoKomando->update($validated);

    return redirect()
        ->route('posko-komando.index')
        ->with('success', 'Posko Komando berhasil diupdate');
}

    public function destroy($id)
    {
        $poskoKomando = PoskoKomando::findOrFail($id);

        $poskoKomando->delete();

        return redirect()
            ->route('posko-komando.index')
            ->with('success', 'Posko Komando berhasil dihapus');
    }
}