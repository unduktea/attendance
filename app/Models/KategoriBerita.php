<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBerita extends Model
{
    use HasFactory;

    // Nama tabel (default dari Laravel = jamak, jadi perlu ditentukan manual)
    protected $table = 'kategori_berita';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'nama',
    ];

    // Jika tabel tidak punya created_at & updated_at
    public $timestamps = false;

    /**
     * Relasi ke berita
     * Satu kategori memiliki banyak berita.
     */
    public function berita() {
        return $this->hasMany(Berita::class, 'kategori', 'id');
    }
}
