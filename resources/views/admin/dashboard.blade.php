@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Pantau dan kelola status pesanan laundry pelanggan.</p>
    </div>
    
    <!-- Stat Card Ringkas -->
    <div class="card bg-primary text-white px-4 py-3">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-hourglass-split fs-2"></i>
            <div>
                <div class="small opacity-75">Pesanan Berstatus Proses</div>
                <div class="fs-4 fw-bold">{{ $totalProses }} Pesanan</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Pelanggan</th>
                        <th>Telp</th>
                        <th>Detail Layanan</th>
                        <th>Total</th>
                        <th style="min-width: 210px;">Status</th>
                        <th class="pe-4">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">VVS-{{ $transaksi->id }}</td>
                            <td class="fw-semibold">{{ $transaksi->nama_pelanggan }}</td>
                            <td>
                                <a href="https://wa.me/62{{ substr($transaksi->telp_pelanggan, 1) }}" 
                                   target="_blank" rel="noopener" 
                                   class="btn btn-sm btn-outline-success rounded-pill">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $transaksi->telp_pelanggan }}
                                </a>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach ($transaksi->detailTransaksis as $detail)
                                        <li>
                                            <span class="fw-semibold">{{ $detail->layanan->nama_layanan }}</span> 
                                            <span class="badge bg-secondary bg-opacity-10 text-dark">x{{ $detail->jumlah }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if (in_array($transaksi->status, ['Selesai']))
                                    {{-- Jika sudah Selesai, matikan dropdown (disabled) atau tampilkan badge --}}
                                    <div class="d-flex align-items-center gap-2">
                                        <select class="form-select form-select-sm bg-light text-muted" disabled>
                                            <option selected>{{ $transaksi->status }}</option>
                                        </select>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-lock-fill"></i>
                                        </span>
                                    </div>
                                @else
                                    {{-- Jika masih Proses, form tetap aktif bisa diubah --}}
                                    <form action="{{ route('admin.transaksis.status', $transaksi) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach (['Proses', 'Selesai', 'Diambil'] as $status)
                                                <option value="{{ $status }}" @selected($transaksi->status === $status)>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                    </form>
                                @endif
                            </td>
                            <td class="pe-4 text-muted small">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection