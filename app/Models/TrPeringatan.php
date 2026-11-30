<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrPeringatan extends Model {
    use HasFactory;

    // Nama tabel
    protected $table = 'tr_peringatan';

    // Primary key bukan auto increment, jadi kita set manual
    protected $primaryKey = 'nomer';
    public $incrementing = false;
    protected $keyType = 'string';

    // Ada timestamps karena migrasi kemarin kita tambahkan
    public $timestamps = true;

    // Kolom yang bisa diisi mass assignment
    protected $fillable = [
        'nomer',
        'kepada',
        'jenis',
        'tanggal',
        'pelaksanaan1',
        'pelaksanaan2',
        'berlaku1',
        'berlaku2',
        'pemberi',
        'uraian',
        'tahu1',
        'tahu2',
        'tahu3',
        'keterangan',
    ];

    /**
     * Relasi ke MJenisSp
     * tr_peringatan.jenis = m_jenis_sp.id
     */
    public function jenisSp() {
        return $this->belongsTo(MJenisSp::class, 'jenis', 'id');
    }

    public function kepadaEmp() {
        return $this->belongsTo(Emp::class, 'kepada', 'empid');
    }

    public function pemberiEmp() {
        return $this->belongsTo(Emp::class, 'pemberi', 'empid');
    }

    private function ambilNomer(): string {
        $counter = new MCounter();
        $angka = $counter->ambilCounter("surat peringatan");
        $nomer = str_pad($angka, 4, "0", STR_PAD_LEFT);
        $tahunIni = date("Y");
        $bulanIni = date("m");
        $hasil = "SP-".$tahunIni.$bulanIni.$nomer;
        return $hasil;
    }

    /**
     * Event creating → isi nomer otomatis
     */
    protected static function booted() {
        static::creating(function ($model) {
            if (empty($model->nomer)) {
                $model->nomer = $model->ambilNomer();
            }
        });
    }
}
