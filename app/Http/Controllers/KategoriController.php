<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\LogAktivitas;

class KategoriController extends Controller
{

    public function index()
    {
        $data = Kategori::latest()->paginate(10);
        return view('admin.kategori.index', compact('data'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100',
            'deskripsi'     => 'nullable',
        ]);
        $kategori = Kategori::create($request->only('nama_kategori', 'deskripsi'));

        LogAktivitas::create([
            'user_id'      => auth()->id(),
            'aksi'         => 'CREATE',
            'tabel_terkait'=> 'kategori',
            'id_terkait'   => $kategori->id,
            'deskripsi'    => 'Tambah kategori: ' . $kategori->nama_kategori,
            'ip_address'   => request()->ip(),
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate(['nama_kategori' => 'required|max:100']);
        $kategori->update($request->only('nama_kategori', 'deskripsi'));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
    }
}
