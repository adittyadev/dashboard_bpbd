<?php

namespace App\Http\Controllers;

use App\Models\StrukturKomando;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class StrukturKomandoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = StrukturKomando::with('ancaman')->latest()->get();

        return view('struktur_komando.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ancamans = Ancaman::all();

        return view('struktur_komando.create', compact('ancamans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_bidang' => 'required|string|max:255',
            'pimpinan' => 'nullable|string|max:255',
            'tugas' => 'nullable|string',
        ]);

        StrukturKomando::create([
            'ancaman_id' => $request->ancaman_id,
            'nama_bidang' => $request->nama_bidang,
            'pimpinan' => $request->pimpinan,
            'tugas' => $request->tugas,
        ]);

        return redirect()
            ->route('struktur-komando.index')
            ->with('success', 'Data struktur komando berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($ancaman_id)
    {
        $ancaman = Ancaman::with('bencana')->findOrFail($ancaman_id);

        $strukturKomandos = StrukturKomando::where('ancaman_id', $ancaman_id)
            ->latest()
            ->get();

        return view('struktur_komando.show', compact('ancaman', 'strukturKomandos', 'ancaman_id'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StrukturKomando $strukturKomando)
    {
        $ancamans = Ancaman::all();

        return view('struktur_komando.edit', compact('strukturKomando', 'ancamans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StrukturKomando $strukturKomando)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_bidang' => 'required|string|max:255',
            'pimpinan' => 'nullable|string|max:255',
            'tugas' => 'nullable|string',
        ]);

        $strukturKomando->update([
            'ancaman_id' => $request->ancaman_id,
            'nama_bidang' => $request->nama_bidang,
            'pimpinan' => $request->pimpinan,
            'tugas' => $request->tugas,
        ]);

        return redirect()
            ->route('struktur-komando.index')
            ->with('success', 'Data struktur komando berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StrukturKomando $strukturKomando)
    {
        $strukturKomando->delete();

        return redirect()
            ->route('struktur-komando.index')
            ->with('success', 'Data struktur komando berhasil dihapus');
    }
}
