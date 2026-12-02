<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';
    protected $fillable = [
        'judul_materi',
        'deskripsi',
        'file_materi',
        'tipe_file',
        'tanggal_upload',
        'mata_pelajaran_id',
        'kategori_materi_id',
        'user_id',
    ];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kategoriMateri()
    {
        return $this->belongsTo(KategoriMateri::class, 'kategori_materi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}