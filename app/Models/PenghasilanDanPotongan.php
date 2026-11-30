<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenghasilanDanPotongan extends Model {
    use HasFactory;

    // Nama tabel (opsional, karena Laravel defaultnya plural)
    protected $table = 'penghasilan_dan_potongan';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment & integer (default true, jadi sebenarnya bisa di-skip)
    public $incrementing = true;

    // Tipe data PK
    protected $keyType = 'int';

    // Kalau tabel tidak pakai created_at & updated_at Laravel
    public $timestamps = false;

    // Kolom yang bisa diisi mass assignment
    protected $fillable = [
        'no_pegawai',
        'penghasilan_id',
        'jumlah',
        'periode',
        'keterangan',
        'tanggal_proses',
        'edit_date',
        'user_id',
        'sebelum_pembulatan',
        'setelah_pembulatan',
        'parameter_numeric',
        'jumlah_setelah_rapel',
        'data_by',
        'npwp',
    ];

    public function jenisPenghasilan() {
        return $this->belongsTo(JenisPenghasilanDanPotongan::class, 'penghasilan_id', 'id');
    }

    /**
     * Relasi ke Emp: no_pegawai → empid
     */
    public function emp() {
        return $this->belongsTo(Emp::class, 'no_pegawai', 'empid');
    }
}
