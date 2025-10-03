<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Kategori;

class TransaksiController extends Controller
{
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $transaksis = Transaksi::with('barang')->get();
        $kategoris = Kategori::all();

        return view('transaksi', compact('transaksis', 'barangs', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->stok) {
            return redirect()->back()->with('error', 'Stok tidak cukup.');
        }

        // Kurangi stok
        $barang->stok -= $request->jumlah;
        $barang->save();

        // Tambah transaksi
        Transaksi::create([
            'barang_id' => $request->barang_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'total_harga' => $request->jumlah * $barang->harga,
        ]);

        return redirect()->route('transaksi')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // Kembalikan stok barang lama
        $oldBarang = $transaksi->barang;
        $oldBarang->stok += $transaksi->jumlah;
        $oldBarang->save();

        // Kurangi stok barang baru
        $newBarang = Barang::findOrFail($request->barang_id);
        if ($request->jumlah > $newBarang->stok) {
            return redirect()->back()->with('error', 'Stok tidak cukup.');
        }
        $newBarang->stok -= $request->jumlah;
        $newBarang->save();

        // Update transaksi
        $transaksi->update([
            'barang_id' => $request->barang_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'total_harga' => $request->jumlah * $newBarang->harga,
        ]);

        return redirect()->route('transaksi')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $barang = $transaksi->barang;

        // Kembalikan stok barang
        $barang->stok += $transaksi->jumlah;
        $barang->save();

        $transaksi->delete();

        return redirect()->route('transaksi')->with('success', 'Transaksi berhasil dihapus.');
    }
}
