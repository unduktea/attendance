<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MStatusTiket extends Model
{
    use HasFactory;

    protected $table = 'm_status_tiket';

    // Primary key
    protected $primaryKey = 'id';

    // Karena primary key varchar, bukan auto increment
    public $incrementing = false;
    protected $keyType = 'string';

    // Tidak pakai created_at & updated_at
    public $timestamps = false;

    // Kolom yang bisa diisi
    protected $fillable = [
        'id',
        'status',
        'kategori',
        'sort',
    ];

    public function tiket() {
        return $this->hasMany(TrTiket::class, 'status', 'id');
    }
}
