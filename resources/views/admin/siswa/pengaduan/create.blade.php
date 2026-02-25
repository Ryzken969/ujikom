@extends('layouts.siswa')
@section('content')
<h4 class="fw-bold mb-4">Buat Pengaduan Baru</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Sarana</label>
                <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id_kategori }}" {{ old('id_kategori')==$k->id_kategori?'selected':'' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Pengaduan</label>
                <input type="text" name="judul_pengaduan" class="form-control @error('judul_pengaduan') is-invalid @enderror" value="{{ old('judul_pengaduan') }}" required>
                @error('judul_pengaduan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Isi Pengaduan</label>
                <textarea name="isi_pengaduan" class="form-control @error('isi_pengaduan') is-invalid @enderror" rows="5" required>{{ old('isi_pengaduan') }}</textarea>
                @error('isi_pengaduan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Pendukung (opsional)</label>
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB</div>
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
                <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection