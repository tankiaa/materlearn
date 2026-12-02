<?php

namespace Database\Seeders;

use App\Models\KategoriMateri;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Tania Saskia, S.Pd.',
            'email' => 'tania@materlearn.test',
            'password' => Hash::make('password123'),
        ]);

        $mapelList = [
            ['kode_mapel' => 'INF-10', 'nama_mapel' => 'Informatika', 'tingkat_kelas' => 'Kelas X', 'deskripsi' => 'Dasar komputasi, algoritma, dan literasi digital'],
            ['kode_mapel' => 'PWPB-11', 'nama_mapel' => 'Pemrograman Web dan Perangkat Bergerak', 'tingkat_kelas' => 'Kelas XI', 'deskripsi' => 'Pengembangan aplikasi web menggunakan HTML, PHP, dan Laravel'],
            ['kode_mapel' => 'BD-11', 'nama_mapel' => 'Basis Data', 'tingkat_kelas' => 'Kelas XI', 'deskripsi' => 'Perancangan ERD, normalisasi, dan query SQL MySQL'],
            ['kode_mapel' => 'TKJ-12', 'nama_mapel' => 'Administrasi Infrastruktur Jaringan', 'tingkat_kelas' => 'Kelas XII', 'deskripsi' => 'Routing, switching, dan manajemen server'],
        ];
        foreach ($mapelList as $mapel) {
            MataPelajaran::create($mapel);
        }

        $kategoriList = [
            ['nama_kategori' => 'Modul Ajar', 'keterangan' => 'Bahan bacaan lengkap per kompetensi dasar'],
            ['nama_kategori' => 'Slide Presentasi', 'keterangan' => 'Salindia ringkasan materi untuk tatap muka di kelas'],
            ['nama_kategori' => 'LKPD & Praktikum', 'keterangan' => 'Lembar Kerja Peserta Didik dan panduan lab'],
            ['nama_kategori' => 'Bank Soal & Evaluasi', 'keterangan' => 'Kumpulan soal latihan dan kuis'],
        ];
        foreach ($kategoriList as $kat) {
            KategoriMateri::create($kat);
        }
    }
}