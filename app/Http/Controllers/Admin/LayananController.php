<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::orderBy('jenis_layanan')->get();

        return view('admin.layanans.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_layanan' => 'required|in:Reguler,Express,Superkilat',
            'harga_layanan' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        Layanan::create($validated);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanans.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_layanan' => 'required|in:Reguler,Express,Superkilat',
            'harga_layanan' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $layanan->update($validated);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil diperbarui.');
    }
    
    public function destroy(Layanan $layanan)
    {
        if ($layanan->detailTransaksis()->exists()) {
            return back()->with('error', 'Layanan sudah dipakai, tidak bisa dihapus.');
        }
        $layanan->delete();

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
