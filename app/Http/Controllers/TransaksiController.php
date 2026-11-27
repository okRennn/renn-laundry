<?php

namespace App\Http\Controllers;

use App\Models\Transaksi; 
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $layanans = Layanan::orderBy('jenis_layanan')->get()->groupBy('jenis_layanan');

        return view('kasir.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'telp_pelanggan' => 'required|string|max:20',
            'layanan_id' => 'required|array',
            'layanan_id.*' => 'exists:layanans,id',
            'kuantitas' => 'required|array',
            'kuantitas.*' => 'integer|min:0|max:500',
        ]);

        $items = [];
        foreach ($request->layanan_id as $index => $layananId) {
            $qty = (int) $request->kuantitas[$index];

            if ($qty > 0) {
                $items[] = ['layanan_id' => $layananId, 'kuantitas' => $qty];
            }
        }

        if (empty($items)) {
            return back()->withInput()->with('error', 'Pilih minimal satu dengan jumlah lebih dari 0.');
        }

        $transaksi = DB::transaction(function () use ($request, $items) {
            $transaksi = Transaksi::create([
                'nama_pelanggan' => $request->nama_pelanggan,
                'telp_pelanggan' => $request->telp_pelanggan,
                'total_harga' => 0,
                'status' => 'Proses',
            ]);

            $totalHarga = 0;

            foreach ($items as $item) {
                $layanan = Layanan::findOrFail($item['layanan_id']);
                $subtotal = $layanan->harga_layanan * $item['kuantitas'];
                $totalHarga += $subtotal;

                $transaksi->detailTransaksis()->create([
                    'layanan_id' => $layanan->id,
                    'jumlah' => $item['kuantitas'],
                    'subtotal' => $subtotal,
                ]);
            }

            $transaksi->update(['total_harga' => $totalHarga]);

            return $transaksi;
        });

        return redirect()->route('home')->with(
            'success',
            'Pesanan Londri-' .$transaksi->id . ' berhasil dibuat. Total harga: Rp ' . number_format($transaksi->total_harga, 0, ',', '.')
        );
    }
}
