<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlbumPeta;
use Illuminate\Support\Facades\Storage;

class AlbumPetaController extends Controller
{
    public function index($ancaman_id)
    {
        $albumPetas = AlbumPeta::where('ancaman_id', $ancaman_id)->get();
        return view('album_peta.index', compact('albumPetas', 'ancaman_id'));
    }

    public function create($ancaman_id)
    {
        return view('album_peta.create', compact('ancaman_id'));
    }

    public function store(Request $request, $ancaman_id)
    {
        $validated = $request->validate([
            'judul_peta' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_upload' => 'nullable|date',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('album-peta', 'public');
        }

        $validated['ancaman_id'] = $ancaman_id;
        AlbumPeta::create($validated);

        return redirect()->route('album-peta.index', $ancaman_id)
            ->with('success', 'Album Peta berhasil ditambahkan');
    }

    public function show($ancaman_id, $id)
    {
        $albumPeta = AlbumPeta::findOrFail($id);
        return view('album_peta.show', compact('albumPeta', 'ancaman_id'));
    }

    public function edit($ancaman_id, $id)
    {
        $albumPeta = AlbumPeta::findOrFail($id);
        return view('album_peta.edit', compact('albumPeta', 'ancaman_id'));
    }

    public function update(Request $request, $ancaman_id, $id)
    {
        $validated = $request->validate([
            'judul_peta' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_upload' => 'nullable|date',
        ]);

        $albumPeta = AlbumPeta::findOrFail($id);

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($albumPeta->gambar) {
                Storage::disk('public')->delete($albumPeta->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('album-peta', 'public');
        }

        $albumPeta->update($validated);

        return redirect()->route('album-peta.index', $ancaman_id)
            ->with('success', 'Album Peta berhasil diupdate');
    }

    public function destroy($ancaman_id, $id)
    {
        $albumPeta = AlbumPeta::findOrFail($id);
        
        // Delete image file
        if ($albumPeta->gambar) {
            Storage::disk('public')->delete($albumPeta->gambar);
        }
        
        $albumPeta->delete();

        return redirect()->route('album-peta.index', $ancaman_id)
            ->with('success', 'Album Peta berhasil dihapus');
    }
}
