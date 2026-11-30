<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPenghasilanDanPotongan extends Model {
    use HasFactory;

    // Nama tabel (karena tidak pakai plural default Laravel)
    protected $table = 'jenis_penghasilan_dan_potongan';

    // Primary key bukan integer, tapi varchar(5)
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Kalau tabel ini tidak punya created_at & updated_at otomatis
    public $timestamps = false;

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'id',
        'name',
        'jenis',
        'tipe_penghasilan_id',
        'plus_minus',
        'sort',
        'terkena_pajak',
        'group_pajak',
        'parameter_pajak',
        'aktif',
        'jenis_pajak_id',
        'mata_uang_id',
        'id_fix',
        'tax_company',
        'tax_employee',
        'sinkron_id',
        'group_component',
        'check_daily_history',
        'check_ll',
        'check_hk',
        'check_hl',
        'check_hln',
        'check_dinas_luar',
        'check_absen',
        'post_data',
        'check_shift',
        'input_date',
        'input_by',
        'edit_date',
        'edit_by',
    ];

    /**
     * Relasi ke PenghasilanDanPotongan
     * id → penghasilan_id
     */
    public function penghasilanPotongan() {
        return $this->hasMany(PenghasilanDanPotongan::class, 'penghasilan_id', 'id');
    }
}
