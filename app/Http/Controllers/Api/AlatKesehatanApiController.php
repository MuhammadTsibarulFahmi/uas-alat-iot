<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AlatKesehatan;

class AlatKesehatanApiController extends Controller
{
    public function index()
    {
        return response()->json(AlatKesehatan::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_alat' => 'required|unique:alat_kesehatans,kode_alat',
            'nama_alat' => 'required',
            'jenis_alat' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_kalibrasi' => 'required|date',
        ]);

        $alat = AlatKesehatan::create($validated);

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $alat
        ], 201);
    }

    public function show($id)
    {
        return response()->json(
            AlatKesehatan::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $alat = AlatKesehatan::findOrFail($id);

        $validated = $request->validate([
            'kode_alat' => 'required|unique:alat_kesehatans,kode_alat,' . $alat->id,
            'nama_alat' => 'required',
            'jenis_alat' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_kalibrasi' => 'required|date',
        ]);

        $alat->update($validated);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $alat
        ]);
    }

    public function destroy($id)
    {
        AlatKesehatan::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
