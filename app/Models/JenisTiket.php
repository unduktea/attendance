<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisTiket extends Model {
    use HasFactory;

    // Nama tabel (karena bukan bentuk jamak Laravel default)
    protected $table = 'jenis_tiket';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment (default true, jadi boleh tidak ditulis, tapi saya eksplisitkan)
    public $incrementing = true;

    // Tipe primary key
    protected $keyType = 'int';

    // Tidak pakai created_at & updated_at bawaan Laravel
    public $timestamps = false;

    // Kolom yang bisa diisi
    protected $fillable = [
        'grp_ticket',
        'jenis',
        'keterangan',
        'sort',
    ];

    public function tiket() {
        return $this->hasMany(TrTiket::class, 'jenis_tiket', 'id');
    }
}
