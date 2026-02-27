@extends('layouts.siswa')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-pencil me-1"></i> Edit Pengaduan
    </h4>
    <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('siswa.pengaduan.update', $pengaduan->id_pengaduan) }}"
              method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Sarana</label>
                <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id_kategori }}"
                            {{ $pengaduan->id_kategori == $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Pengaduan</label>
                <input type="text" name="judul_pengaduan"
                       class="form-control @error('judul_pengaduan') is-invalid @enderror"
                       value="{{ old('judul_pengaduan', $pengaduan->judul_pengaduan) }}"
                       placeholder="Tulis judul pengaduan..." required>
                @error('judul_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Isi Pengaduan</label>
                <textarea name="isi_pengaduan" rows="5"
                          class="form-control @error('isi_pengaduan') is-invalid @enderror"
                          placeholder="Jelaskan pengaduan secara detail..."
                          required>{{ old('isi_pengaduan', $pengaduan->isi_pengaduan) }}</textarea>
                @error('isi_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pendukung
                    <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span>
                </label>
                @if($pengaduan->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $pengaduan->foto) }}"
                             class="img-thumbnail" style="max-height:150px">
                        <p class="text-muted small mt-1">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" name="foto"
                       class="form-control @error('foto') is-invalid @enderror"
                       accept="image/*">
                <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update Pengaduan
                </button>
                <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection