@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')
@section('page_title', 'Perbarui Data Mata Pelajaran')
@section('page_icon', 'bi-pencil-square')

@section('content')
<div class="card-soft p-4 col-lg-8">
    <form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Kode Mata Pelajaran</label>
            <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" class="form-control @error('kode_mapel') is-invalid @enderror">
            @error('kode_mapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" class="form-control @error('nama_mapel') is-invalid @enderror">
            @error('nama_mapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tingkat Kelas</label>
            <select name="tingkat_kelas" class="form-select @error('tingkat_kelas') is-invalid @enderror">
                <option value="Kelas X" {{ old('tingkat_kelas', $mapel->tingkat_kelas) == 'Kelas X' ? 'selected' : '' }}>Kelas X</option>
                <option value="Kelas XI" {{ old('tingkat_kelas', $mapel->tingkat_kelas) == 'Kelas XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="Kelas XII" {{ old('tingkat_kelas', $mapel->tingkat_kelas) == 'Kelas XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>
            @error('tingkat_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pink px-4"><i class="bi bi-check-circle me-1"></i> Perbarui</button>
            <a href="{{ route('mapel.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection