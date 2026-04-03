<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = User::latest()->paginate(10);
        return view('admin.users.index', compact('data'));
    }

    /**
     * Tambahkan fungsi ini untuk menampilkan halaman create.blade.php
     */
    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'], // Perbaikan: hapus 'email' dari rule
            'password' => ['required', 'min:8'],
            'role'     => ['required', 'in:admin,petugas,peminjam'],
        ]);

        User::create([
            'nama'      => $request->nama,
            'email'  => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * INI DIA YANG HILANG: Fungsi untuk menampilkan form edit
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $id],
            'role'     => ['required', 'in:admin,petugas,peminjam'],
        ]);

        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->role = $request->role;

        // Tambahan: Pastikan is_active juga terupdate jika ada di form
        if ($request->has('is_active')) {
            $user->is_active = $request->is_active;
        }

        if ($request->filled('password')) {
            $request->validate(['password' => ['min:8']]);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($id == auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
