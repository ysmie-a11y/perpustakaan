<?php

namespace App\Http\Controllers;

use App\Models\Peminjamen;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjamen::with('anggota','buku')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $anggota = Anggota::all();
        $buku = Buku::all();

        return view('peminjaman.create', compact('anggota','buku'));
    }

    public function store(Request $request)
    {

        Peminjamen::create([
           
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
        ]);

        return redirect()->route('peminjaman.index');
    }

    public function edit($id)
    {
        $peminjaman = Peminjamen::findOrFail($id);
        $anggota = Anggota::all();
        $buku = Buku::all();

        return view('peminjaman.edit', compact('peminjaman','anggota','buku'));
    }

    // ===================== UPDATE =====================
    public function update(Request $request, $id)
    {
        $request->validate([
            
            'anggota_id' => 'required',
            'buku_id' => 'required',
            'tanggal_peminjaman' => 'required|date',
        ]);

        $peminjaman = Peminjamen::findOrFail($id);

        $peminjaman->update([
          
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
        ]);

        return redirect()->route('peminjaman.index');
    }
    public function destroy($id)
    {
        Peminjamen::destroy($id);

        return redirect()->route('peminjaman.index');
    }
}
?>