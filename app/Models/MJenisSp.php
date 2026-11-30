<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MJenisSp extends Model {
    use HasFactory;

    // Nama tabel
    protected $table = 'm_jenis_sp';

    // Primary key
    protected $primaryKey = 'id';

    // Karena kita tidak pakai timestamps (created_at & updated_at)
    public $timestamps = false;

    // Kolom yang bisa diisi mass assignment
    protected $fillable = [
        'nama',
        'level',
    ];

    /**
     * Relasi ke TrPeringatan
     * m_jenis_sp.id = tr_peringatan.jenis
     */
    public function peringatans() {
        return $this->hasMany(TrPeringatan::class, 'jenis', 'id');
    }
}
