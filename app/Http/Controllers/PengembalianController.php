<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function create($transaksi_id)
    {
        $transaksi = Transaksi::with('detailTransaksis.kostum', 'pelanggan')->findOrFail($transaksi_id);
        if ($transaksi->pengembalian) {
            return redirect()->back()->with('error', 'Sudah dikembalikan!');
        }
        return view('pengembalians.create', compact('transaksi'));
    }

    public function store(Request $request, $transaksi_id)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date',
            'kondisi_kembali' => 'required|in:baik,rusak_ringan,rusak_berat',
            'jenis_kerusakan' => 'required|in:tidak_ada,kecil,sedang,besar',
        ]);

        $transaksi = Transaksi::findOrFail($transaksi_id);
        if ($transaksi->pengembalian) {
            return redirect()->back()->with('error', 'Sudah dikembalikan!');
        }

        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        $jatuhTempo = Carbon::parse($transaksi->tanggal_jatuh_tempo);
        $keterlambatan = max(0, $jatuhTempo->diffInDays($tanggalKembali, false));

        // Hitung denda keterlambatan (contoh Rp 15.000/hari)
        $dendaKeterlambatan = $keterlambatan * 15000;

        // Denda kerusakan (sesuai pilihan)
        $dendaKerusakan = match ($request->jenis_kerusakan) {
            'kecil' => 25000,
            'sedang' => 75000,
            'besar' => 200000,
            default => 0,
        };

        $totalDenda = $dendaKeterlambatan + $dendaKerusakan;

        Pengembalian::create([
            'transaksi_id' => $transaksi->id,
            'tanggal_kembali' => $tanggalKembali,
            'kondisi_kembali' => $request->kondisi_kembali,
            'keterlambatan_hari' => $keterlambatan,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'denda_kerusakan' => $dendaKerusakan,
            'denda_keterlambatan' => $dendaKeterlambatan,
            'total_denda' => $totalDenda,
        ]);
        // Stok kembali bertambah sesuai jumlah nyewa awal
        foreach ($transaksi->detailTransaksis as $detail) {
            $detail->kostum->increment('stok', $detail->jumlah);  
        }
        $transaksi->status = 'selesai';
        $transaksi->save();

        return redirect()->route('transaksis.index')->with('success', 'Pengembalian berhasil! Total denda: Rp ' . number_format($totalDenda, 0, ',', '.'));
    }
}