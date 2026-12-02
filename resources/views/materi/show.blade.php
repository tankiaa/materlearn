@extends('layouts.app')

@section('title', 'Detail & Preview Materi')
@section('page_title', 'Pratinjau Dokumen & QR Code Materi')
@section('page_icon', 'bi-file-earmark-pdf-fill')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Info Materi & QR Code -->
    <div class="col-lg-4">
        <div class="card-soft p-4 mb-4">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: #fce4ec; color: #c2185b;">
                {{ $materi->kategoriMateri->nama_kategori ?? 'Materi' }}
            </span>
            <h5 class="fw-bold text-dark mb-2">{{ $materi->judul_materi }}</h5>
            <p class="text-muted small mb-3">{{ $materi->deskripsi ?: 'Tidak ada deskripsi tambahan untuk materi ini.' }}</p>

            <ul class="list-group list-group-flush small mb-4">
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Mata Pelajaran</span>
                    <span class="fw-semibold text-end">{{ $materi->mataPelajaran->nama_mapel ?? '-' }}</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Tingkat Kelas</span>
                    <span class="fw-semibold">{{ $materi->mataPelajaran->tingkat_kelas ?? '-' }}</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Format Dokumen</span>
                    <span class="badge bg-primary-subtle text-primary">{{ strtoupper($materi->tipe_file) }}</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Tanggal Unggah</span>
                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($materi->tanggal_upload)->translatedFormat('d F Y') }}</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Diunggah Oleh</span>
                    <span class="fw-semibold">{{ $materi->user->name ?? 'Guru' }}</span>
                </li>
            </ul>

            <div class="d-grid gap-2">
                <a href="{{ route('materi.download', $materi->id) }}" class="btn btn-pink">
                    <i class="bi bi-download me-1"></i> Unduh File ({{ strtoupper($materi->tipe_file) }})
                </a>
                <a href="{{ route('materi.index') }}" class="btn btn-light border rounded-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Materi
                </a>
            </div>
        </div>

        <!-- Kartu Inovasi QR Code -->
        <div class="card-soft p-4 text-center">
            <h6 class="fw-bold mb-1"><i class="bi bi-qr-code-scan text-danger me-1"></i> QR Code Akses Cepat</h6>
            <small class="text-muted d-block mb-3">Pindai kode QR ini untuk membuka tautan materi</small>
            <div id="qrcode" class="d-inline-block p-3 bg-white rounded-4 border"></div>
        </div>
    </div>

    <!-- Kolom Kanan: Preview Dokumen -->
    <div class="col-lg-8">
        <div class="card-soft p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-text-fill text-primary me-1"></i> Pratinjau Dokumen</h6>
                <a href="{{ asset('storage/' . $materi->file_materi) }}" target="_blank" class="btn btn-soft-blue btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru
                </a>
            </div>

            @if ($materi->tipe_file === 'pdf')
                <iframe src="{{ asset('storage/' . $materi->file_materi) }}" width="100%" height="620px" style="border: 1px solid #fce4ec; border-radius: 14px;"></iframe>
            @else
                <div class="text-center py-5 px-3 rounded-4" style="background-color: #fff9fb; border: 1px dashed #f8bbd0;">
                    <i class="bi bi-file-earmark-word-fill text-primary" style="font-size: 3.5rem;"></i>
                    <h6 class="fw-bold mt-3">Pratinjau Langsung Hanya Tersedia untuk Format PDF</h6>
                    <p class="text-muted small mb-3">
                        Dokumen ini berformat <strong>{{ strtoupper($materi->tipe_file) }}</strong>. Silakan unduh file untuk membukanya menggunakan Microsoft Word atau PowerPoint.
                    </p>
                    <a href="{{ route('materi.download', $materi->id) }}" class="btn btn-pink">
                        <i class="bi bi-download me-1"></i> Unduh Dokumen Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: "{{ route('materi.show', $materi->id) }}",
        width: 150,
        height: 150,
        colorDark: "#880e4f",
        colorLight: "#ffffff"
    });
</script>
@endpush