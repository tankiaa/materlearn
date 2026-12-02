@extends('layouts.app')

@section('title', 'Unggah Materi')
@section('page_title', 'Unggah Materi Pembelajaran Baru')
@section('page_icon', 'bi-cloud-arrow-up-fill')

@section('content')
<div class="card-soft p-4 col-lg-8">
    <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Materi Pembelajaran</label>
            <input type="text" name="judul_materi" value="{{ old('judul_materi') }}" class="form-control @error('judul_materi') is-invalid @enderror" placeholder="Contoh: Modul 1 - Pengenalan Framework Laravel 10">
            @error('judul_materi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" class="form-select @error('mata_pelajaran_id') is-invalid @enderror">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach ($mapelList as $m)
                        <option value="{{ $m->id }}" {{ old('mata_pelajaran_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->kode_mapel }} - {{ $m->nama_mapel }} ({{ $m->tingkat_kelas }})
                        </option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Materi</label>
                <select name="kategori_materi_id" class="form-select @error('kategori_materi_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoriList as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_materi_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_materi_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Tanggal Unggah</label>
                <input type="date" name="tanggal_upload" value="{{ old('tanggal_upload', date('Y-m-d')) }}" class="form-control @error('tanggal_upload') is-invalid @enderror">
                @error('tanggal_upload') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-7">
                <label class="form-label fw-semibold">File Dokumen Materi (PDF / DOCX / PPTX)</label>
                <input type="file" name="file_materi" accept=".pdf,.doc,.docx,.ppt,.pptx" class="form-control @error('file_materi') is-invalid @enderror">
                <small class="text-muted">Maksimal 10 MB. File PDF dapat dipratinjau langsung di browser.</small>
                @error('file_materi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi / Ringkasan Materi</label>
            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Tuliskan kompetensi dasar atau ringkasan isi materi...">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pink px-4">
                <i class="bi bi-cloud-arrow-up me-1"></i> Unggah & Simpan
            </button>
            <a href="{{ route('materi.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection