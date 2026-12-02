@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Analitik Materlearn')
@section('page_icon', 'bi-grid-1x2-fill')

@section('content')
<!-- Hero Banner Interaktif -->
<div class="card-soft p-4 mb-4 border-0" style="background: linear-gradient(135deg, #fce4ec 0%, #fff5f7 48%, #e3f2fd 100%);">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold" style="background-color: #ffffff; color: #c2185b;">
                <i class="bi bi-stars me-1"></i> Sistem Informasi Pengelolaan Materi Pembelajaran
            </span>
            <h4 class="fw-bold text-dark mb-1">Pusat Manajemen Modul & Bahan Ajar Digital</h4>
            <p class="text-muted small mb-0">
                Organisasikan mata pelajaran, klasifikasikan kategori bahan ajar, serta kelola dokumen pembelajaran digital dalam satu ruang kerja terpadu.
            </p>
        </div>
        <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="{{ route('mapel.create') }}" class="btn btn-pink btn-sm px-3 py-2">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mapel
            </a>
            <a href="{{ route('kategori.create') }}" class="btn btn-soft-blue btn-sm px-3 py-2">
                <i class="bi bi-tag me-1"></i> Tambah Kategori
            </a>
        </div>
    </div>
</div>

<!-- 3 Kartu Statistik Interaktif (Klik untuk masuk ke modul) -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('mapel.index') }}" class="text-decoration-none">
            <div class="card-soft card-hover p-4 h-100" style="background: linear-gradient(135deg, #ffffff 60%, #fce4ec 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">Total Mata Pelajaran</span>
                        <h2 class="fw-extrabold mb-1" style="color: #c2185b;">{{ $jumlahMapel }}</h2>
                        <small class="text-danger fw-semibold">Lihat detail mapel <i class="bi bi-arrow-right"></i></small>
                    </div>
                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width: 58px; height: 58px; background-color: #fce4ec; color: #d81b60;">
                        <i class="bi bi-book-half fs-3"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('kategori.index') }}" class="text-decoration-none">
            <div class="card-soft card-hover p-4 h-100" style="background: linear-gradient(135deg, #ffffff 60%, #e3f2fd 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">Kategori Materi</span>
                        <h2 class="fw-extrabold mb-1 text-primary">{{ $jumlahKategori }}</h2>
                        <small class="text-primary fw-semibold">Kelola kategori <i class="bi bi-arrow-right"></i></small>
                    </div>
                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width: 58px; height: 58px; background-color: #e3f2fd; color: #1976d2;">
                        <i class="bi bi-tags-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('materi.index') }}" class="text-decoration-none">
            <div class="card-soft card-hover p-4 h-100" style="background: linear-gradient(135deg, #ffffff 60%, #f3e5f5 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">Materi Terunggah</span>
                        <h2 class="fw-extrabold mb-1" style="color: #7b1fa2;">{{ $jumlahMateri }}</h2>
                        <small style="color: #7b1fa2;" class="fw-semibold">Buka repositori <i class="bi bi-arrow-right"></i></small>
                    </div>
                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width: 58px; height: 58px; background-color: #f3e5f5; color: #7b1fa2;">
                        <i class="bi bi-file-earmark-richtext-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Grafik Interaktif & Materi Terbaru -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line-fill text-danger me-1"></i> Distribusi Materi per Mata Pelajaran</h6>
                    <small class="text-muted">Klik tombol di kanan untuk mengganti jenis visualisasi grafik</small>
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-pink active" id="btnBarChart" onclick="switchChartType('bar')">Batang</button>
                    <button type="button" class="btn btn-outline-secondary" id="btnLineChart" onclick="switchChartType('line')">Garis</button>
                </div>
            </div>
            <canvas id="grafikMateri" height="145"></canvas>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4 h-100">
            <h6 class="fw-bold mb-1"><i class="bi bi-pie-chart-fill text-primary me-1"></i> Proporsi Kategori Materi</h6>
            <small class="text-muted d-block mb-3">Sebaran file berdasarkan jenis bahan ajar</small>
            <div style="max-height: 230px;" class="d-flex justify-content-center">
                <canvas id="grafikKategori"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card-soft p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-danger me-1"></i> Aktivitas Unggahan Materi Terbaru</h6>
                <a href="{{ route('materi.index') }}" class="btn btn-soft-blue btn-sm">Lihat Semua Materi</a>
            </div>

            @forelse ($materiTerbaru as $item)
                <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <div class="fw-bold text-dark">{{ $item->judul_materi }}</div>
                        <small class="text-muted">
                            {{ $item->mataPelajaran->nama_mapel ?? '-' }} • {{ $item->kategoriMateri->nama_kategori ?? '-' }}
                        </small>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: #fce4ec; color: #c2185b;">
                        {{ strtoupper($item->tipe_file) }}
                    </span>
                </div>
            @empty
                <div class="text-center py-4 rounded-4" style="background-color: #fff9fb; border: 1px dashed #f8bbd0;">
                    <i class="bi bi-cloud-arrow-up fs-2 text-danger d-block mb-1"></i>
                    <div class="fw-semibold text-dark small">Belum ada file materi yang diunggah</div>
                    <small class="text-muted">Klik menu <strong>Materi Belajar</strong> untuk mulai mengunggah file dokumen pembelajaran.</small>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labelsMapel = @json($labelsMapel);
    const dataMateriMapel = @json($dataMateriMapel);
    let currentChartType = 'bar';

    const ctxMapel = document.getElementById('grafikMateri');
    let mapelChart = new Chart(ctxMapel, {
        type: currentChartType,
        data: {
            labels: labelsMapel,
            datasets: [{
                label: 'Jumlah Materi',
                data: dataMateriMapel,
                backgroundColor: ['#f48fb1', '#90caf9', '#ce93d8', '#80cbc4', '#ffcc80'],
                borderColor: '#ec407a',
                borderWidth: 2,
                borderRadius: 10,
                tension: 0.35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    function switchChartType(type) {
        if (currentChartType === type) return;
        currentChartType = type;
        mapelChart.destroy();
        mapelChart = new Chart(ctxMapel, {
            type: type,
            data: {
                labels: labelsMapel,
                datasets: [{
                    label: 'Jumlah Materi',
                    data: dataMateriMapel,
                    backgroundColor: type === 'bar'
                        ? ['#f48fb1', '#90caf9', '#ce93d8', '#80cbc4', '#ffcc80']
                        : 'rgba(236, 64, 122, 0.16)',
                    borderColor: '#ec407a',
                    borderWidth: 2,
                    borderRadius: 10,
                    tension: 0.35,
                    fill: type === 'line'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        document.getElementById('btnBarChart').className = type === 'bar' ? 'btn btn-pink active' : 'btn btn-outline-secondary';
        document.getElementById('btnLineChart').className = type === 'line' ? 'btn btn-pink active' : 'btn btn-outline-secondary';
    }

    const ctxKategori = document.getElementById('grafikKategori');
    new Chart(ctxKategori, {
        type: 'doughnut',
        data: {
            labels: @json($labelsKategori),
            datasets: [{
                data: @json($dataMateriKategori),
                backgroundColor: ['#f48fb1', '#64b5f6', '#ba68c8', '#4db6ac', '#ffb74d'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { size: 11 } }
                }
            }
        }
    });
</script>
@endpush