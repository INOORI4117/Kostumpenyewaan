<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Kostum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi.
     */
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'detailTransaksis.kostum'])->paginate(10);
        return view('transaksis.index', compact('transaksis'));
    }

    /**
     * Menampilkan formulir untuk membuat transaksi baru.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        // Hanya tampilkan kostum yang stoknya lebih dari 0
        $kostums = Kostum::where('stok', '>', 0)->get(); 
        return view('transaksis.create', compact('pelanggans', 'kostums'));
    }

    /**
     * Menyimpan transaksi baru ke database.
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_sewa' => 'required|date',
            'lama_sewa' => 'required|integer|min:1',
            'kostum_id' => 'required|array',
            'kostum_id.*' => 'required|exists:kostums,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        // 2. PROSES TRANSAKSI (Menggunakan DB::transaction untuk memastikan semua berhasil atau semua dibatalkan)
        try {
            DB::transaction(function () use ($request) {
                $tanggalJatuhTempo = Carbon::parse($request->tanggal_sewa)->addDays($request->lama_sewa - 1);
                
                $transaksi = Transaksi::create([
                    'pelanggan_id' => $request->pelanggan_id,
                    'tanggal_sewa' => $request->tanggal_sewa,
                    'tanggal_jatuh_tempo' => $tanggalJatuhTempo->toDateString(),
                    'status' => 'dipinjam',
                    'total_biaya' => 0, 
                ]);

                $totalBiaya = 0;

                // 2.2. LOOPING UNTUK DETAIL TRANSAKSI DAN UPDATE STOK
                foreach ($request->kostum_id as $index => $kostumId) {
                    $kostum = Kostum::lockForUpdate()->find($kostumId); // Gunakan lockForUpdate untuk mencegah race condition
                    $jumlah = $request->jumlah[$index];
                    $lamaSewa = $request->lama_sewa;

                    // Cek Stok
                    if ($kostum->stok < $jumlah) {
                        // Jika stok tidak cukup, throw exception untuk membatalkan seluruh transaksi (rollback)
                        throw new \Exception("Stok {$kostum->nama_kostum} tidak cukup. Tersisa: {$kostum->stok}.");
                    }

                    // Hitung subtotal: Harga Sewa x Jumlah x Lama Sewa
                    $subtotal = $kostum->harga_sewa * $jumlah * $lamaSewa;
                    $totalBiaya += $subtotal;

                    // Simpan Detail Transaksi
                    DetailTransaksi::create([
                        'transaksi_id'   => $transaksi->id,
                        'kostum_id'      => $kostumId,
                        'jumlah'         => $jumlah,
                        'harga_subtotal' => $subtotal, // Menggunakan variabel yang sudah dihitung
                    ]);

                    // Kurangi stok dan simpan
                    $kostum->stok -= $jumlah;
                    $kostum->save();
                }

                // 2.3. UPDATE TOTAL BIAYA PADA TRANSAKSI UTAMA
                $transaksi->total_biaya = $totalBiaya;
                $transaksi->save();
            });
        } catch (\Exception $e) {
            // Jika ada exception (misalnya stok kurang), kembalikan dengan pesan error
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
        
        // 3. REDIRECT SUKSES
        return redirect()->route('transaksis.index')->with('success', 'Transaksi penyewaan berhasil dibuat!');
    }

    public function hapusRiwayat(Transaksi $transaksi)
    {
        // Cuma boleh hapus kalau sudah dikembalikan
        if (!$transaksi->pengembalian) {
            return redirect()->back()->with('error', 'Transaksi belum dikembalikan, tidak bisa dihapus!');
        }

        // Hapus detail transaksi dulu
        $transaksi->detailTransaksis()->delete();

        // Hapus pengembalian
        $transaksi->pengembalian()->delete();

        // Hapus transaksi utama
        $transaksi->delete();

        return redirect()->route('transaksis.index')
                        ->with('success', 'Riwayat transaksi berhasil dihapus dari sistem!');
    }
    /**
     * Menampilkan detail transaksi.
     */
    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['pelanggan', 'detailTransaksis.kostum', 'pengembalian']);
        return view('transaksis.show', compact('transaksi'));
    }

    // Tambah edit, update, destroy kalau butuh nanti
}