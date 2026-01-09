<?php

namespace App\Http\Controllers;

use App\Models\AlatKesehatan;
use Illuminate\Http\Request;

class AlatKesehatanController extends Controller
{
    /**
     * Menampilkan daftar alat kesehatan
     */
    public function index()
    {
        $alats = AlatKesehatan::all();
        return view('alat.index', compact('alats'));
    }

    /**
     * Menampilkan form tambah alat
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Menyimpan data alat ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alat_kesehatans,kode_alat',
            'nama_alat' => 'required',
            'jenis_alat' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_kalibrasi' => 'nullable|date'
        ]);

        AlatKesehatan::create($request->all());

        return redirect()->route('alat.index')
                         ->with('success', 'Data alat kesehatan berhasil ditambahkan');
    }

    /**
     * Menampilkan detail alat (opsional, tapi lengkap REST)
     */
    public function show(AlatKesehatan $alat)
    {
        return view('alat.show', compact('alat'));
    }

    /**
     * Menampilkan form edit alat
     */
    public function edit(AlatKesehatan $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    /**
     * Mengupdate data alat
     */
    public function update(Request $request, AlatKesehatan $alat)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alat_kesehatans,kode_alat,' . $alat->id,
            'nama_alat' => 'required',
            'jenis_alat' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_kalibrasi' => 'nullable|date'
        ]);

        $alat->update($request->all());

        return redirect()->route('alat.index')
                         ->with('success', 'Data alat kesehatan berhasil diperbarui');
    }

    /**
     * Menghapus data alat
     */
    public function destroy(AlatKesehatan $alat)
    {
        $alat->delete();

        return redirect()->route('alat.index')
                         ->with('success', 'Data alat kesehatan berhasil dihapus');
    }
}
