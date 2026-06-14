<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjamen;
use App\Models\Anggota;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    // DAFTAR BUKU
    public function buku()
    {
        $buku = Buku::all();
        return view('lihat buku', compact('buku'));
    }

    // FORM PINJAM
    public function pinjam()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        return view('pinjam', compact('buku'));
    }

    // SIMPAN PEMINJAMAN
    public function storePinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'tanggal_peminjaman' => 'required'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        Peminjamen::create([
            'user_id' =>session('user_id'),
            'buku_id' => $request->buku_id,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'status' => 'Dipinjam'
        ]);

        $buku->decrement('stok');

        return redirect('/dashboard')->with('success', 'Buku berhasil dipinjam');
    }

    // FORM ANGGOTA
    public function formAnggota()
    {
        $anggota = Anggota::where('user_id', session('user_id'))->first();

        return view('anggota', compact('anggota'));
    }

    // SIMPAN ANGGOTA
    public function storeAnggota(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
        ]);

        Anggota::updateOrCreate(
            [
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
            ]
        );

        return redirect('/dashboard')->with('success', 'Profil berhasil disimpan');
    }

    public function editAnggota()
{
    $anggota = Anggota::where('user_id', session('user_id'))->first();

    if (!$anggota) {
        return redirect('/dashboard/anggota')
            ->with('error', 'Data anggota belum ada');
    }

    return view('edit-anggota', compact('anggota'));
}

public function updateAnggota(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'kelas' => 'nullable',
        'alamat' => 'nullable',
        'no_hp' => 'nullable',
    ]);

    $anggota = Anggota::where('user_id', session('user_id'))->first();

    if (!$anggota) {
        return redirect('/dashboard/anggota')
            ->with('error', 'Data tidak ditemukan');
    }

    $anggota->update([
        'nama' => $request->nama,
        'kelas' => $request->kelas,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
    ]);

    return redirect('/dashboard/anggota')
        ->with('success', 'Data berhasil diupdate');
}
}
