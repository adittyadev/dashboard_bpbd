<?php

namespace App\Http\Controllers;

use App\Models\Ancaman;
use App\Models\AsumsiDampak;
use Illuminate\Http\Request;

class AsumsiDampakController extends Controller
{
    public function index()
    {
        $data = AsumsiDampak::with('ancaman')
            ->latest()
            ->get();

        return view('asumsi_dampak.index', compact('data'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('asumsi_dampak.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
        ]);

        AsumsiDampak::create($request->all());

        return redirect()
            ->route('asumsi-dampak.index')
            ->with('success', 'Data asumsi dampak berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $asumsiDampak = AsumsiDampak::findOrFail($id);

        $ancamans = Ancaman::all();

        return view('asumsi_dampak.edit', compact(
            'asumsiDampak',
            'ancamans'
        ));
    }

    public function update(Request $request, string $id)
    {
        $asumsiDampak = AsumsiDampak::findOrFail($id);

        $request->validate([
            'ancaman_id' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
        ]);

        $asumsiDampak->update($request->all());

        return redirect()
            ->route('asumsi-dampak.index')
            ->with('success', 'Data asumsi dampak berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $asumsiDampak = AsumsiDampak::findOrFail($id);

        $asumsiDampak->delete();

        return redirect()
            ->route('asumsi-dampak.index')
            ->with('success', 'Data asumsi dampak berhasil dihapus');
    }
}