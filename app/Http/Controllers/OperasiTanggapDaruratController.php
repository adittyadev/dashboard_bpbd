<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OperasiTanggapDarurat;
use App\Models\Ancaman;

class OperasiTanggapDaruratController extends Controller
{

    public function index()
    {
        $operasiTanggapDarurats = OperasiTanggapDarurat::with('ancaman')->latest()->get();

        return view('operasi_tanggap_darurat.index', compact('operasiTanggapDarurats'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('operasi_tanggap_darurat.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ancaman_id' => 'required',
            'nama_fase' => 'required|string|max:255',
            'tindakan' => 'required|string',
        ]);

        OperasiTanggapDarurat::create($validated);

        return redirect()->route('operasi.index')
            ->with('success', 'Operasi Tanggap Darurat berhasil ditambahkan');
    }

    public function show($ancaman_id)
    {
        $ancaman = Ancaman::with('bencana')->findOrFail($ancaman_id);

        $operasiList = OperasiTanggapDarurat::where('ancaman_id', $ancaman_id)
            ->latest()
            ->get();

        return view('operasi_tanggap_darurat.show', compact('ancaman', 'operasiList', 'ancaman_id'));
    }

    public function edit($ancaman_id, $id)
    {
        $operasi = OperasiTanggapDarurat::findOrFail($id);
        return view('operasi_tanggap_darurat.edit', compact('operasi', 'ancaman_id'));
    }

    public function update(Request $request, $ancaman_id, $id)
    {
        $validated = $request->validate([
            'nama_fase' => 'required|string|max:255',
            'tindakan' => 'required|string',
        ]);

        $operasi = OperasiTanggapDarurat::findOrFail($id);
        $operasi->update($validated);

        return redirect()->route('operasi.index', $ancaman_id)
            ->with('success', 'Operasi Tanggap Darurat berhasil diupdate');
    }

    public function destroy($ancaman_id, $id)
    {
        $operasi = OperasiTanggapDarurat::findOrFail($id);
        $operasi->delete();

        return redirect()->route('operasi.index', $ancaman_id)
            ->with('success', 'Operasi Tanggap Darurat berhasil dihapus');
    }
}
