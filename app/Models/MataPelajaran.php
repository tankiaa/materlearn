<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';
    protected $fillable = ['kode_mapel', 'nama_mapel', 'tingkat_kelas', 'deskripsi'];

    public function materi()
    {
        return $this->hasMany(Materi::class, 'mata_pelajaran_id');
    }
}