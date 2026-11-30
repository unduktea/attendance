<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model {
    use HasFactory;

    // Nama tabel (default dari Laravel = "beritas", jadi kita override)
    protected $table = 'berita';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'tanggal',
        'judul',
        'deskripsi',
        'kategori',
    ];

    // Kalau tidak pakai created_at & updated_at
    public $timestamps = false;

    /**
     * Relasi ke kategori_berita
     * Banyak berita hanya milik satu kategori.
     */
    public function kategoriBerita() {
        return $this->belongsTo(KategoriBerita::class, 'kategori', 'id');
    }
}
