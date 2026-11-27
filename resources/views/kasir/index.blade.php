@extends('layouts.app')

@section('title', 'Kasir Laundry')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="mb-4">
            <h2 class="fw-bold mb-1">Kasir Layanan Laundry</h2>
            <p class="text-muted">Pilih layanan, isi data pelanggan, lalu kirim pesanan.</p>
        </div>

        <form action="{{ route('transaksis.store') }}" method="POST">
            @csrf

            <!-- Card Data Pelanggan -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-person-vcard me-2"></i>Informasi Pelanggan</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan" value="{{ old('nama_pelanggan') }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-whatsapp text-success"></i></span>
                                <input type="text" name="telp_pelanggan" class="form-control" placeholder="081234567890" value="{{ old('telp_pelanggan') }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Layanan per Kategori -->
            @foreach ($layanans as $jenis_layanan => $items)
                <div class="d-flex align-items-center gap-2 mt-4 mb-3">
                    <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">{{ $jenis_layanan }}</span>
                    <hr class="flex-grow-1 my-0">
                </div>

                <div class="row g-3">
                    @foreach ($items as $layanan)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card card-hover h-100">
                                <div class="card-body d-flex flex-column justify-content-between p-4">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title fw-bold mb-0">{{ $layanan->nama_layanan }}</h6>
                                        </div>
                                        <p class="card-text text-muted small mb-3">{{ $layanan->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="fw-bold text-primary fs-5 mb-3">
                                            Rp {{ number_format($layanan->harga_layanan, 0, ',', '.') }}
                                        </p>
                                        <input type="hidden" name="layanan_id[]" value="{{ $layanan->id }}">
                                        
                                        <div class="bg-light p-2 rounded-3 d-flex align-items-center justify-content-between">
                                            <label class="form-label mb-0 small fw-semibold ps-2">Jumlah / Kg:</label>
                                            <input type="number" 
                                                   name="kuantitas[]" 
                                                   class="form-control form-control-sm text-center fw-bold qty-input" 
                                                   style="width: 90px;"
                                                   data-harga="{{ $layanan->harga_layanan }}"
                                                   value="0" min="0" max="500">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <!-- Sticky Bottom Bar Total & Submit -->
            <div class="card mt-5 border-primary border-opacity-25 bg-white">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <span class="text-muted d-block small">Estimasi Total Tagihan</span>
                        <h3 class="fw-bold text-primary mb-0" id="total-estimasi">Rp 0</h3>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-send-check me-2"></i>Kirim Pesanan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Hitung total estimasi otomatis saat jumlah diubah
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.qty-input');
        const totalDisplay = document.getElementById('total-estimasi');

        function hitungTotal() {
            let total = 0;
            inputs.forEach(input => {
                const qty = parseInt(input.value) || 0;
                const harga = parseInt(input.dataset.harga) || 0;
                if (qty > 0) total += qty * harga;
            });
            totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        inputs.forEach(input => {
            input.addEventListener('input', hitungTotal);
        });
    });
</script>
@endsection