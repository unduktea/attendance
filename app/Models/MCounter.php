<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MCounter extends Model {
    use HasFactory;

    protected $table = 'm_counter';
    public $eror = "";

    protected $fillable = [
        'tahun', 'bulan', 'judul', 'angka'
    ];

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    private function nilaiInteger($angka) {
        if ($angka == null) return 0;
        if ($angka == "") return 0;
        if (is_integer($angka)) return $angka;
        return intval($angka);
    }

    public function ambilCounter($judul) {
        $this->eror = "";
        $tahunIni = date("Y");
        $bulanIni = $this->nilaiInteger(date("m"));
        $sesuatu = DB::table("m_counter")->select("id", "angka")
            ->where("tahun", "=", $tahunIni)
            ->where("bulan", "=", $bulanIni)
            ->where("judul", "=", $judul)
            ->first();
        if (!$sesuatu) {
            $this->tahun = $tahunIni;
            $this->bulan = $bulanIni;
            $this->judul = $judul;
            $this->angka = 1;
            $this->save();
            return 1;
        }
        $angka = $this->nilaiInteger($sesuatu->angka) + 1;
        try {
            DB::table("m_counter")
                ->where("id", $sesuatu->id)
                ->update(['angka' => $angka]);
        }
        catch(Exception $e){
            $this->eror =  "Gagal menyimpan data counter: ".$e->getMessage();
        }
        return $angka;
    }
}
