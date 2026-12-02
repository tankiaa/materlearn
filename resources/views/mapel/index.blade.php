@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('page_title', 'Kelola Data Mata Pelajaran')
@section('page_icon', 'bi-book-half')

@section('content')
<div class="card-soft p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('mapel.create') }}" class="btn btn-pink">
            <i class="bi bi-plus-circle me-1"></i> Tambah Mata Pelajaran
        </a>

        <form action="{{ route('mapel.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="width: 230px;" placeholder="Cari kode / nama mapel...">
            <select name="tingkat_kelas" class="form-select" style="width: 165px;">
                <option value="">Semua Tingkat</option>
                <option value="Kelas X" {{ request('tingkat_kelas') == 'Kelas X' ? 'selected' : '' }}>Kelas X</option>
                <option value="Kelas XI" {{ request('tingkat_kelas') == 'Kelas XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="Kelas XII" {{ request('tingkat_kelas') == 'Kelas XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>
            <button type="submit" class="btn btn-soft-blue px-3"><i class="bi bi-search me-1"></i> Cari</button>
            <a href="{{ route('mapel.index') }}" class="btn btn-light border rounded-3">Reset</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th width="13%">Kode</th>
                    <th>Nama Mata Pelajaran</th>
                    <th width="14%">Tingkat</th>
                    <th width="15%">Jumlah Materi</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mapel as $item)
                    <tr>
                        <td class="fw-semibold">{{ $mapel->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #e3f2fd; color: #1565c0;">
                                {{ $item->kode_mapel }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->nama_mapel }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 65) ?: 'Tidak ada deskripsi' }}</small>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 bg-light text-dark border">{{ $item->tingkat_kelas }}</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1" style="background-color: #fce4ec; color: #c2185b;">
                                {{ $item->materi_count }} file
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('mapel.edit', $item->id) }}" class="btn btn-warning btn-sm rounded-3 fw-semibold">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('mapel.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-3 fw-semibold">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Data mata pelajaran tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $mapel->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection