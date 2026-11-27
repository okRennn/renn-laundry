@extends('layouts.app')

@section('title', 'Kelola Layanan')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Kelola Layanan & Harga</h2>
        <p class="text-muted mb-0">Atur daftar paket layanan laundry yang tersedia untuk kasir.</p>
    </div>
    <a href="{{ route('admin.layanans.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Layanan</th>
                        <th>Jenis Layanan</th>
                        <th>Harga</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($layanans as $layanan)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $layanan->nama_layanan }}</div>
                                @if($layanan->deskripsi)
                                    <small class="text-muted">{{ $layanan->deskripsi }}</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeColor = match($layanan->jenis_layanan) {
                                        'Superkilat' => 'bg-danger',
                                        'Express' => 'bg-warning text-dark',
                                        default => 'bg-info text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badgeColor }} rounded-pill px-3">{{ $layanan->jenis_layanan }}</span>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($layanan->harga_layanan, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.layanans.edit', $layanan) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.layanans.destroy', $layanan) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection