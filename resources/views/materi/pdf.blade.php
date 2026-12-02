<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Materi Pembelajaran - Materlearn</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222222;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #c2185b;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            color: #c2185b;
            font-size: 18px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #555555;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 10.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #fce4ec;
            color: #880e4f;
            font-weight: bold;
            text-align: left;
            padding: 8px;
            border: 1px solid #e0b0c2;
        }
        td {
            padding: 7px 8px;
            border: 1px solid #dddddd;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #fff9fb;
        }
        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 10.5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>MATERLEARN — LAPORAN REKAPITULASI MATERI PEMBELAJARAN</h2>
        <p>Sistem Informasi Pengelolaan Materi Pembelajaran Digital</p>
    </div>

    <div class="meta">
        <strong>Filter Mata Pelajaran:</strong> {{ $namaMapelFilter }} &nbsp;|&nbsp;
        <strong>Filter Kategori:</strong> {{ $namaKategoriFilter }} &nbsp;|&nbsp;
        <strong>Total Dokumen:</strong> {{ $materi->count() }} file &nbsp;|&nbsp;
        <strong>Dicetak:</strong> {{ date('d/m/Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="26%">Judul Materi</th>
                <th width="22%">Mata Pelajaran</th>
                <th width="14%">Kategori</th>
                <th width="8%">Format</th>
                <th width="11%">Tgl Unggah</th>
                <th width="15%">Pengunggah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->judul_materi }}</strong><br>
                        <span style="color: #666; font-size: 9.5px;">{{ $item->deskripsi ?? '-' }}</span>
                    </td>
                    <td>{{ $item->mataPelajaran->kode_mapel ?? '' }} - {{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td>{{ $item->kategoriMateri->nama_kategori ?? '-' }}</td>
                    <td>{{ strtoupper($item->tipe_file) }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_upload)->format('d/m/Y') }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 15px;">Tidak ada data materi pembelajaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Bukittinggi, {{ date('d F Y') }}<br>
        Guru Pengampu,<br><br><br>
        <strong>{{ Auth::user()->name }}</strong>
    </div>
</body>
</html>