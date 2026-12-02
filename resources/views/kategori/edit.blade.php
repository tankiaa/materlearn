@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page_title', 'Perbarui Kategori Materi')
@section('page_icon', 'bi-pencil-square')

@section('content')
<div class="card-soft p-4 col-lg-7">
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control @error('nama_kategori') is-invalid @enderror">
            @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Keterangan</label>
            <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $kategori->keterangan) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pink px-4"><i class="bi bi-check-circle me-1"></i> Perbarui</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection