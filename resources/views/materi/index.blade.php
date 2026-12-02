@extends('layouts.app')

@section('title', 'Materi Belajar')
@section('page_title', 'Repositori Materi Pembelajaran')
@section('page_icon', 'bi-file-earmark-richtext-fill')

@section('content')
<div class="card-soft p-4">
    <!-- Baris Tombol Aksi Utama -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('materi.create') }}" class="btn btn-pink">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Materi Baru
            </a>
            <a href="{{ route('materi.cetakPdf', request()->query()) }}" class="btn btn-soft-blue">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh Laporan PDF
            </a>
        </div>

        <span class="text-muted small">
            Total ditampilkan: <strong>{{ $materi->total() }}</strong> materi
        </span>
    </div>

    <!-- Form Pencarian dan Filter -->
    <form action="{{ route('materi.index') }}" method="GET" class="row g-2 mb-4 p-3 rounded-4" style="background-color: #fff9fb; border: 1px solid #fce4ec;">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul atau deskripsi materi...">
        </div>
        <div class="col-md-3">
            <select name="mata_pelajaran_id" class="form-select">
                <option value="">Semua Mata Pelajaran</option>
                @foreach ($mapelList as $m)
                    <option value="{{ $m->id }}" {{ request('mata_pelajaran_id') == $m->id ? 'selected' : '' }}>
                        {{ $m->kode_mapel }} - {{ $m->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="kategori_materi_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k->id }}" {{ request('kategori_materi_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-pink w-100"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('materi.index') }}" class="btn btn-light border rounded-3" title="Reset Filter">
                <i class="bi bi-arrow-clockwise"></i>
            </a>
        </div>
    </form>

    <!-- Tabel Data Materi -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul Materi</th>
                    <th width="20%">Mata Pelajaran</th>
                    <th width="15%">Kategori</th>
                    <th width="9%">Format</th>
                    <th width="12%">Tanggal</th>
                    <th width="21%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materi as $item)
                    <tr>
                        <td class="fw-semibold">{{ $materi->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->judul_materi }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 55) ?: 'Tidak ada keterangan tambahan' }}</small>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-2 py-1 mb-1" style="background-color: #e3f2fd; color: #1565c0;">
                                {{ $item->mataPelajaran->kode_mapel ?? '-' }}
                            </span>
                            <div class="small fw-semibold text-dark">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 bg-light text-dark border">
                                {{ $item->kategoriMateri->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if ($item->tipe_file === 'pdf')
                                <span class="badge rounded-pill px-3 py-1 bg-danger-subtle text-danger border border-danger-subtle">PDF</span>
                            @elseif (in_array($item->tipe_file, ['doc', 'docx']))
                                <span class="badge rounded-pill px-3 py-1 bg-primary-subtle text-primary border border-primary-subtle">{{ strtoupper($item->tipe_file) }}</span>
                            @else
                                <span class="badge rounded-pill px-3 py-1 bg-warning-subtle text-dark border border-warning-subtle">{{ strtoupper($item->tipe_file) }}</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ \Carbon\Carbon::parse($item->tanggal_upload)->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('materi.show', $item->id) }}" class="btn btn-info btn-sm text-white rounded-3 fw-semibold" title="Preview & QR Code">
                                    <i class="bi bi-eye-fill"></i> Detail
                                </a>
                                <a href="{{ route('materi.download', $item->id) }}" class="btn btn-success btn-sm rounded-3" title="Unduh File">
                                    <i class="bi bi-download"></i>
                                </a>
                                <a href="{{ route('materi.edit', $item->id) }}" class="btn btn-warning btn-sm rounded-3" title="Edit Materi">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('materi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus materi beserta file dokumennya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm rounded-3" title="Hapus Materi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-folder2-open fs-2 d-block mb-2 text-danger opacity-50"></i>
                            Belum ada materi pembelajaran yang sesuai filter. Klik <strong>Unggah Materi Baru</strong> untuk menambahkan dokumen.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $materi->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection