<div class="mb-3">
    <label class="form-label fw-semibold">Nama Layanan</label>
    <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Komplit Setrika"
           value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}" required>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">Jenis Layanan</label>
        <select name="jenis_layanan" class="form-select">
            @foreach (['Reguler', 'Express', 'Superkilat'] as $jenis_layanan)
                <option value="{{ $jenis_layanan }}" @selected(old('jenis_layanan', $layanan->jenis_layanan ?? '') === $jenis_layanan)>
                    {{ $jenis_layanan }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">Harga Layanan (Rp)</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="harga_layanan" class="form-control" min="0" placeholder="0"
                   value="{{ old('harga_layanan', $layanan->harga_layanan ?? '') }}" required>
        </div>
    </div>
</div>

<div class="mb-4">
    <label class="form-label fw-semibold">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
    <textarea name="deskripsi" rows="3" class="form-control" placeholder="Keterangan estimasi pengerjaan atau detail layanan...">{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
</div>