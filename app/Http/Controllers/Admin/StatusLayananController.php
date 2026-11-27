<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class StatusLayananController extends Controller
{
    public function update(Request $request, Transaksi $transaksi)
{
    // Cegah perubahan jika status sudah Selesai atau Diambil
    if (in_array($transaksi->status, ['Selesai'])) {
        return back()->with('error', 'Status pesanan yang sudah selesai tidak dapat diubah lagi.');
    }

    $request->validate([
        'status' => 'required|in:Proses,Selesai,Diambil',
    ]);

    $transaksi->update([
        'status' => $request->status,
    ]);

    return back()->with('success', 'Status pesanan VVS-' . $transaksi->id . ' berhasil diperbarui.');
}
}
