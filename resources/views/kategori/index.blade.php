@extends('layouts.app')

@section('title', 'Kategori Materi')
@section('page_title', 'Kelola Kategori Materi')
@section('page_icon', 'bi-tags-fill')

@section('content')
<div class="card-soft p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('kategori.create') }}" class="btn btn-pink">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </a>

        <form action="{{ route('kategori.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="width: 250px;" placeholder="Cari nama kategori...">
            <button type="submit" class="btn btn-soft-blue px-3"><i class="bi bi-search me-1"></i> Cari</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-light border rounded-3">Reset</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th width="26%">Nama Kategori</th>
                    <th>Keterangan</th>
                    <th width="15%">Total Materi</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td class="fw-semibold">{{ $kategori->firstItem() + $loop->index }}</td>
                        <td class="fw-bold text-dark">{{ $item->nama_kategori }}</td>
                        <td class="text-muted">{{ $item->keterangan ?? '-' }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1" style="background-color: #e3f2fd; color: #1565c0;">
                                {{ $item->materi_count }} file
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('kategori.edit', $item->id) }}" class="btn btn-warning btn-sm rounded-3 fw-semibold">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kategori materi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $kategori->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection