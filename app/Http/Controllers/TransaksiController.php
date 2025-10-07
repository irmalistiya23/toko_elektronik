<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('barang'); // eager load relasi barang
    
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
    
            $query->where(function($q) use ($search) {
                // Search di tabel transaksi sendiri (tanggal)
                $q->where('tanggal', 'like', "%{$search}%")
                  // Search di relasi barang
                  ->orWhereHas('barang', function($q2) use ($search) {
                      $q2->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }
    
        $transaksis = $query->orderBy('tanggal', 'desc')->paginate(8)->withQueryString(); 

        $barangs = Barang::all(); 
    
        return view('transaksi', compact('transaksis', 'barangs'));
    }
    
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
        ]);

        // Ambil barang
        $barang = Barang::findOrFail($request->barang_id);

        // Cek stok
        if ($request->jumlah > $barang->stok) {
            return redirect()->back()->with('error', 'Jumlah beli melebihi stok yang tersedia! Stok tersedia: '.$barang->stok);
        }

        // Hitung total harga
        $total_harga = $barang->harga * $request->jumlah;

        // Buat transaksi
        Transaksi::create([
            'barang_id' => $request->barang_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
        ]);

        // Kurangi stok barang
        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()->back()->with('error', 'Tunggu Konfirmasi Admin!');
    }

    public function update(Request $request, $id)
    {
        // Validasi input dasar
        $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
        ]);

        // Ambil transaksi
        $transaksi = Transaksi::findOrFail($id);
        $barang = Barang::findOrFail($transaksi->barang_id);

        $maxStok = $barang->stok + $transaksi->jumlah;

        if ($request->jumlah > $maxStok) {
            return redirect()->back()->with('error', 'Jumlah beli melebihi stok yang tersedia! Stok tersedia: '.$barang->stok);
        }

        // Hitung total harga baru
        $total_harga = $barang->harga * $request->jumlah;

        // Update transaksi
        $transaksi->update([
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
        ]);

        // Update stok barang
        $barang->stok = $maxStok - $request->jumlah;
        $barang->save();

        return redirect()->back()->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }

    public function accept($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->status = 'accepted';
        $transaksi->save();
    
        session()->push('notif', "Pesanan {$transaksi->barang->nama_barang} diterima. Tunggu kedatangannya!");
    
        return redirect()->back()->with('success', 'Transaksi diterima.');
    }
    
    public function reject($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->status = 'rejected';
        $transaksi->save();
    
        session()->push('notif', "Pesanan {$transaksi->barang->nama_barang} ditolak.");
    
        return redirect()->back()->with('error', 'Transaksi ditolak.');
    }    
}
