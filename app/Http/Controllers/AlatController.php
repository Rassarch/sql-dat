<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use App\Models\Kategori;

class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Alat::with('kategori')->latest()->paginate(10);
        return view('admin.alat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.alat.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_alat' => 'required|max:150',
            'kode_alat' => 'required|unique:alat,kode_alat',
            'stok_total' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik, rusak_ringan, rusak_berat',
         ]);

         $data = $request->only([
            'kategori_id', 'nama_alat', 'kode_alat',
            'deskripsi', 'stok_total', 'kondisi'
          ]);
          $data['stok_tersedia'] = $data['stok_total'];

          Alat::create($data);
          return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alat $alat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alat $alat)
    {
        $kategori = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_alat'  => 'required|max:150',
            'kode_alat'  => 'required|unique:alat,kode_alat,' . $alat->id,
            'stok_total' => 'required|integer|min:1',
            'kondisi'    => 'required|in:baik,rusak_ringan,rusak_berat',
        ]);
        $alat->update($request->only('kategori_id', 'nama_alat', 'kode_alat', 'deskripsi', 'kondisi', 'stok_total'));
        return redirect()->route('admin.alat.index')->with('success', 'Alat diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alat $alat)
    {
        $alat->delete();
        return redirect()->route('admin.alat.index')->with('success', 'Alat dihapus.');
    }

    public function indexPeminjam()
    {
        $data = Alat::with('kategori')->where('stok_tersedia', '>', 0)->where('kondisi', 'baik')->paginate(10);
        return view('peminjam.alat', compact('data'));
    }
}
