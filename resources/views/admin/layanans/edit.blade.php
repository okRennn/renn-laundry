@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-9 col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="fw-bold mb-0">Edit Layanan</h3>
            <a href="{{ route('admin.layanans.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('admin.layanans.update', $layanan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.layanans._form')
                    <div class="d-grid d-sm-flex justify-content-sm-end gap-2">
                        <a href="{{ route('admin.layanans.index') }}" class="btn btn-light">Batal</a>
                        <button class="btn btn-primary px-4">Perbarui Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection