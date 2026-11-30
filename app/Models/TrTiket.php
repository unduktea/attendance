<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrTiket extends Model {
    use HasFactory;

    // Nama tabel (karena tidak sesuai konvensi plural Laravel)
    protected $table = 'tr_tiket';

    // Primary key bukan auto increment
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Tidak pakai created_at dan updated_at default Laravel
    public $timestamps = false;

    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'id',
        'tanggal',
        'jenis_tiket',
        'value',
        'keterangan',
        'user_from',
        'follow_by',
        'follow_date',
        'status',
        'ket_follow',
        'cabang',
        'file',
        'file_follow',
        'created_by',
        'created_date',
        'approved_by',
        'approved_date',
    ];

    public function jenizTiket() {
        return $this->belongsTo(JenisTiket::class, 'jenis_tiket', 'id');
    }

    public function statusTiket() {
        return $this->belongsTo(MStatusTiket::class, 'status', 'id');
    }
}
