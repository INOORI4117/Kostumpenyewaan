<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pengembalian;
use App\Models\Kostum;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $bulanIni = now()->format('Y-m');
        $pendapatanBulanIni = Transaksi::whereMonth('tanggal_sewa', now()->month)
                                       ->whereYear('tanggal_sewa', now()->year)
                                       ->sum('total_biaya');

        $totalDenda = Pengembalian::sum('total_denda');

        $kostumTerlaris = Transaksi::with('detailTransaksis.kostum')
            ->get()
            ->pluck('detailTransaksis')
            ->flatten()
            ->groupBy('kostum.nama_kostum')
            ->map->sum('jumlah')
            ->sortDesc()
            ->take(5);

        return view('laporans.index', compact('pendapatanBulanIni', 'totalDenda', 'kostumTerlaris'));
    }

    public function pendapatan(Request $request)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');
        $transaksi = Transaksi::whereYear('tanggal_sewa', substr($bulan, 0, 4))
                              ->whereMonth('tanggal_sewa', substr($bulan, 5, 2))
                              ->with('pelanggan')
                              ->get();

        $total = $transaksi->sum('total_biaya');

        return view('laporans.pendapatan', compact('transaksi', 'total', 'bulan'));
    }

    public function cetakPendapatan($bulan)
    {
        $transaksi = Transaksi::whereYear('tanggal_sewa', substr($bulan, 0, 4))
                              ->whereMonth('tanggal_sewa', substr($bulan, 5, 2))
                              ->with('pelanggan')
                              ->get();

        $total = $transaksi->sum('total_biaya');
        $periode = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y');

        $pdf = PDF::loadView('laporans.cetak-pendapatan', compact('transaksi', 'total', 'periode'));
        return $pdf->stream('Laporan_Pendapatan_'.$bulan.'.pdf');
    }
}