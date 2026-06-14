<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\{Peminjamen, User};
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman')->get();

        return view('pengembalian.index', compact('pengembalian'));
    }

     public function create()
    {
        $peminjaman = Peminjamen::with(['user', 'buku'])
            ->where('status', 'Dipinjam')
            ->get();

        return view('pengembalian.create', compact('peminjaman'));
    }

    // ===================== STORE =====================
    public function store(Request $request)
    {
        
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamen,id',
            'tanggal_kembali' => 'required|date',
        ]);

        $pinjam = Peminjamen::findOrFail($request->peminjaman_id);

        // simpan pengembalian
        Pengembalian::create([
            'peminjaman_id' => $pinjam->id,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        // update status peminjaman
        $pinjam->update([
            'status' => 'Dikembalikan'
        ]);

        return redirect()->route('pengembalian.index');
    }


    public function destroy($id)
    {
        Pengembalian::destroy($id);

        return redirect()->route('pengembalian.index');
    }
}
?>