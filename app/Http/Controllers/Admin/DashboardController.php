<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('detailTransaksis')->latest()->get();
        $totalProses = Transaksi::where('status', 'Proses')->count();

        return view('admin.dashboard', compact('transaksis', 'totalProses'));
    }
}
