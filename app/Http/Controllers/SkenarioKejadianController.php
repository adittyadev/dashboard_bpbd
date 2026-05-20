<?php

namespace App\Http\Controllers;

use App\Models\SkenarioKejadian;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class SkenarioKejadianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = SkenarioKejadian::with('ancaman')->latest()->get();

        return view('skenario_kejadian.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ancamans = Ancaman::all();

        return view('skenario_kejadian.create', compact('ancamans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'waktu_kejadian' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'pemicu' => 'nullable|string',
            'jarak' => 'nullable|string',
            'gelombang_pertama' => 'nullable|string',
            'gelombang_lanjutan' => 'nullable|string',
            'landaan_tsunami' => 'nullable|string',
            'durasi' => 'nullable|string',
            'peringatan_dini' => 'nullable|string',
            'cakupan_wilayah' => 'nullable|string',
            'video_url' => 'nullable|string',
        ]);

        SkenarioKejadian::create([
            'ancaman_id' => $request->ancaman_id,
            'waktu_kejadian' => $request->waktu_kejadian,
            'lokasi' => $request->lokasi,
            'pemicu' => $request->pemicu,
            'jarak' => $request->jarak,
            'gelombang_pertama' => $request->gelombang_pertama,
            'gelombang_lanjutan' => $request->gelombang_lanjutan,
            'landaan_tsunami' => $request->landaan_tsunami,
            'durasi' => $request->durasi,
            'peringatan_dini' => $request->peringatan_dini,
            'cakupan_wilayah' => $request->cakupan_wilayah,
            'video_url' => $request->video_url,
        ]);

        return redirect()
            ->route('skenario-kejadian.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(SkenarioKejadian $skenarioKejadian)
    {
        return view('skenario_kejadian.show', compact('skenarioKejadian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SkenarioKejadian $skenarioKejadian)
    {
        $ancamans = Ancaman::all();

        return view('skenario_kejadian.edit', compact('skenarioKejadian', 'ancamans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SkenarioKejadian $skenarioKejadian)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'waktu_kejadian' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'pemicu' => 'nullable|string',
            'jarak' => 'nullable|string',
            'gelombang_pertama' => 'nullable|string',
            'gelombang_lanjutan' => 'nullable|string',
            'landaan_tsunami' => 'nullable|string',
            'durasi' => 'nullable|string',
            'peringatan_dini' => 'nullable|string',
            'cakupan_wilayah' => 'nullable|string',
            'video_url' => 'nullable|string',
        ]);

        $skenarioKejadian->update([
            'ancaman_id' => $request->ancaman_id,
            'waktu_kejadian' => $request->waktu_kejadian,
            'lokasi' => $request->lokasi,
            'pemicu' => $request->pemicu,
            'jarak' => $request->jarak,
            'gelombang_pertama' => $request->gelombang_pertama,
            'gelombang_lanjutan' => $request->gelombang_lanjutan,
            'landaan_tsunami' => $request->landaan_tsunami,
            'durasi' => $request->durasi,
            'peringatan_dini' => $request->peringatan_dini,
            'cakupan_wilayah' => $request->cakupan_wilayah,
            'video_url' => $request->video_url,
        ]);

        return redirect()
            ->route('skenario-kejadian.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SkenarioKejadian $skenarioKejadian)
    {
        $skenarioKejadian->delete();

        return redirect()
            ->route('skenario-kejadian.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
