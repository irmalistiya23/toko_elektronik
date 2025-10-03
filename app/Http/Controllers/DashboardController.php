<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total barang dan kategori
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();

        // Ambil data transaksi per bulan: total harga & total jumlah
        $transaksiPerBulan = Transaksi::selectRaw('MONTH(tanggal) as bulan, SUM(total_harga) as total_harga, SUM(jumlah) as total_jumlah')
            ->whereYear('tanggal', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Siapkan label bulan & dataset
        $labels = [];
        $totalsHarga = [];
        $totalsJumlah = [];

        for ($m = 1; $m <= 12; $m++) {
            $labels[] = Carbon::create()->month($m)->format('F'); // Januari, Februari, dst
            $monthData = $transaksiPerBulan->firstWhere('bulan', $m);

            $totalsHarga[] = $monthData->total_harga ?? 0;
            $totalsJumlah[] = $monthData->total_jumlah ?? 0;
        }

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'labels',
            'totalsHarga',
            'totalsJumlah'
        ));
    }
}
