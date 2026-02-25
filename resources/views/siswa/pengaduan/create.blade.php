@extends('layouts.siswa')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-plus-circle me-1"></i> Buat Pengaduan Baru
    </h4>
    <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Sarana</label>
                <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id_kategori }}" 
                            {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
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
                       value="{{ old('judul_pengaduan') }}" 
                       placeholder="Tulis judul pengaduan..." required>
                @error('judul_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Isi Pengaduan</label>
                <textarea name="isi_pengaduan" rows="5"
                          class="form-control @error('isi_pengaduan') is-invalid @enderror"
                          placeholder="Jelaskan pengaduan secara detail..." required>{{ old('isi_pengaduan') }}</textarea>
                @error('isi_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pendukung <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="file" name="foto" 
                       class="form-control @error('foto') is-invalid @enderror" 
                       accept="image/*">
                <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Kirim Pengaduan
                </button>
                <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection