<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        // Pagination 5 per page
        $barangs = $query->paginate(8)->withQueryString();
        $kategoris = Kategori::all();

        return view('home', compact('barangs', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang',
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
        ], [
            'kode_barang.unique' => 'Kode Barang sudah ada!',
        ]);

        try {
            Barang::create($request->all());
            return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambah barang!');
        }
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
        ], [
            'kode_barang.unique' => 'Kode Barang sudah ada!',
        ]);

        try {
            $barang->update($request->all());
            return redirect()->back()->with('success', 'Barang berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui barang!');
        }
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->transaksis()->count() > 0) {
            return redirect()->back()->with('error', 'Barang tidak bisa dihapus karena masih ada di transaksi.');
        }

        $barang->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus.');
    }

    public function indexUser(Request $request)
    {
        $query = Barang::with('kategori');
    
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }
    
        $barangs = $query->paginate(8)->withQueryString();
    
        // Ambil notifikasi dari session
        $notifs = session('notif', []);
    
        return view('user.barang', compact('barangs', 'notifs'));
    }    

    public function beli(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->stok) {
            return redirect()->back()->with('error', 'Jumlah beli melebihi stok yang tersedia! Stok tersedia: '.$barang->stok);
        }

        $total_harga = $barang->harga * $request->jumlah;

        Transaksi::create([
            'barang_id' => $request->barang_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
        ]);

        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan!');
    }
}