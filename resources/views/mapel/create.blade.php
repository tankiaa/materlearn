@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')
@section('page_title', 'Tambah Mata Pelajaran Baru')
@section('page_icon', 'bi-journal-plus')

@section('content')
<div class="card-soft p-4 col-lg-8">
    <form action="{{ route('mapel.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Kode Mata Pelajaran</label>
            <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}" class="form-control @error('kode_mapel') is-invalid @enderror" placeholder="Contoh: RPL-12">
            @error('kode_mapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" class="form-control @error('nama_mapel') is-invalid @enderror" placeholder="Contoh: Pemrograman Berorientasi Objek">
            @error('nama_mapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tingkat Kelas</label>
            <select name="tingkat_kelas" class="form-select @error('tingkat_kelas') is-invalid @enderror">
                <option value="">-- Pilih Tingkat Kelas --</option>
                <option value="Kelas X" {{ old('tingkat_kelas') == 'Kelas X' ? 'selected' : '' }}>Kelas X</option>
                <option value="Kelas XI" {{ old('tingkat_kelas') == 'Kelas XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="Kelas XII" {{ old('tingkat_kelas') == 'Kelas XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>
            @error('tingkat_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Tuliskan ruang lingkup materi pelajaran...">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pink px-4"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('mapel.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection