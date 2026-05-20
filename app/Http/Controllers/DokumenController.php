<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class DokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Dokumen::with('ancaman')->latest()->get();

        return view('dokumen.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ancamans = Ancaman::all();

        return view('dokumen.create', compact('ancamans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'judul' => 'nullable|string|max:255',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',
            'jenis_dokumen' => 'nullable|string|max:100',
        ]);

        $fileName = null;

        if ($request->hasFile('file_dokumen')) {

            $file = $request->file('file_dokumen');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/dokumen'), $fileName);
        }

        Dokumen::create([
            'ancaman_id' => $request->ancaman_id,
            'judul' => $request->judul,
            'file_dokumen' => $fileName,
            'jenis_dokumen' => $request->jenis_dokumen,
        ]);

        return redirect()
            ->route('dokumen.index')
            ->with('success', 'Dokumen berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokumen $dokumen)
    {
        return view('dokumen.show', compact('dokumen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokumen $dokumen)
    {
        $ancamans = Ancaman::all();

        return view('dokumen.edit', compact('dokumen', 'ancamans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'judul' => 'nullable|string|max:255',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',
            'jenis_dokumen' => 'nullable|string|max:100',
        ]);

        $fileName = $dokumen->file_dokumen;

        if ($request->hasFile('file_dokumen')) {

            if (
                $dokumen->file_dokumen &&
                file_exists(public_path('uploads/dokumen/' . $dokumen->file_dokumen))
            ) {
                unlink(public_path('uploads/dokumen/' . $dokumen->file_dokumen));
            }

            $file = $request->file('file_dokumen');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/dokumen'), $fileName);
        }

        $dokumen->update([
            'ancaman_id' => $request->ancaman_id,
            'judul' => $request->judul,
            'file_dokumen' => $fileName,
            'jenis_dokumen' => $request->jenis_dokumen,
        ]);

        return redirect()
            ->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokumen $dokumen)
    {
        if (
            $dokumen->file_dokumen &&
            file_exists(public_path('uploads/dokumen/' . $dokumen->file_dokumen))
        ) {
            unlink(public_path('uploads/dokumen/' . $dokumen->file_dokumen));
        }

        $dokumen->delete();

        return redirect()
            ->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus');
    }
}
