@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Materi Baru')
@section('page_icon', 'bi-tag-fill')

@section('content')
<div class="card-soft p-4 col-lg-7">
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" class="form-control @error('nama_kategori') is-invalid @enderror" placeholder="Contoh: Panduan Praktikum Lab">
            @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Keterangan</label>
            <textarea name="keterangan" rows="3" class="form-control" placeholder="Penjelasan singkat penggunaan kategori ini...">{{ old('keterangan') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pink px-4"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection