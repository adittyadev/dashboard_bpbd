<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JaringanKomunikasi;
use App\Models\Ancaman;

class JaringanKomunikasiController extends Controller
{
    public function index()
    {
        $jaringanKomunikasis = JaringanKomunikasi::with('ancaman')->latest()->get();
        return view('jaringan_komunikasi.index', compact('jaringanKomunikasis'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('jaringan_komunikasi.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ancaman_id' => 'required',
            'jenis_komunikasi' => 'required|string|max:255',
            'nama_instansi' => 'required|string|max:255',
            'frekuensi' => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        JaringanKomunikasi::create($validated);

        return redirect()->route('jaringan_komunikasi.index')
            ->with('success', 'Jaringan Komunikasi berhasil ditambahkan');
    }

    public function show($ancaman_id)
    {
        $ancaman = Ancaman::with('bencana')->findOrFail($ancaman_id);

        $jaringanList = JaringanKomunikasi::where('ancaman_id', $ancaman_id)
            ->latest()
            ->get();

        return view('jaringan_komunikasi.show', compact('ancaman', 'jaringanList', 'ancaman_id'));
    }

    public function edit($id)
    {
        $jaringanKomunikasi = JaringanKomunikasi::findOrFail($id);
        return view('jaringan-komunikasi.edit', compact('jaringanKomunikasi', 'ancaman_id'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jenis_komunikasi' => 'required|string|max:255',
            'nama_instansi' => 'required|string|max:255',
            'frekuensi' => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $jaringanKomunikasi = JaringanKomunikasi::findOrFail($id);
        $jaringanKomunikasi->update($validated);

        return redirect()->route('jaringan-komunikasi.index', $ancaman_id)
            ->with('success', 'Jaringan Komunikasi berhasil diupdate');
    }

    public function destroy($ancaman_id, $id)
    {
        $jaringanKomunikasi = JaringanKomunikasi::findOrFail($id);
        $jaringanKomunikasi->delete();

        return redirect()->route('jaringan-komunikasi.index', $ancaman_id)
            ->with('success', 'Jaringan Komunikasi berhasil dihapus');
    }
}
