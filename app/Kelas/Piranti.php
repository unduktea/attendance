<?php


namespace App\Kelas;

use Illuminate\Support\Facades\File;

class Piranti
{
    private function angkaAkhirBulan($sBulan, $iTahun = 2001) {
        switch ($sBulan) {
            case "Januari":
            case "Maret":
            case "Mei":
            case "Juli":
            case "Agustus":
            case "Oktober":
            case "Desember": return 31;
            case 2:
                if ($iTahun % 4 == 0) return 29;
                return 28;
            default: return 30;
        }
    }

    // --- merubah angka integer ke ekuivalen 2 digit stringnya ---
    public function angka2($iAngka) {
        if ($iAngka < 10) return "0".strval($iAngka);
        return strval($iAngka);
    }

    private function namaBulanJadiAngka($sBulan)  {
        switch ($sBulan) {
            case "Januari":
                return "01";
            case "January":
                return "01";
            case "Februari":
                return "02";
            case "February":
                return "02";
            case "Maret":
                return "03";
            case "March":
                return "03";
            case "April":
                return "04";
            case "Mei":
                return "05";
            case "May":
                return "05";
            case "Juni":
                return "06";
            case "June":
                return "06";
            case "Juli":
                return "07";
            case "July":
                return "07";
            case "Agustus":
                return "08";
            case "August":
                return "08";
            case "September":
                return "09";
            case "Oktober":
                return "10";
            case "October":
                return "10";
            case "November":
                return "11";
        }
        return "12";
    }

    public function akhirBulan($sBulan, $iTahun)  {
        $iAngka = $this->angkaAkhirBulan($sBulan, $iTahun);
        $sAngka = $this->angka2($iAngka);
        $sAngkaBulan = $this->namaBulanJadiAngka($sBulan);
        return strval(round($iTahun))."-".$sAngkaBulan."-".$sAngka;
    }

    public function awalBulan($sBulan, $iTahun) {
        $sAngkaBulan = $this->namaBulanJadiAngka($sBulan);
        return strval(round($iTahun))."-".$sAngkaBulan."-"."01";
    }

    public function tulisKeFile($data, $fileName) {
        $tz = 'Asia/Jakarta';
        $tanggal = new \DateTime("now", new \DateTimeZone($tz));
        $data = "\n\n".$tanggal->format("Y-m-d H:i:s").": \n".$data;
        // --- tulis ke file text ---
        file_put_contents(public_path('/logs/'.$fileName), $data, FILE_APPEND);
    }

    public function rawSql($kueri): String {
        $sql = vsprintf(
            str_replace('?', "'%s'", $kueri->toSql()),
            $kueri->getBindings()
        );
        return $sql;
    }

    function zGet($strink) {
        $hasil = isset($_GET[$strink]) ? $_GET[$strink] : "";
        if ($hasil == null) return "";
        return $hasil;
    }

    function zPost($strink) {
        $hasil = isset($_POST[$strink]) ? $_POST[$strink] : "";
        if ($hasil == null) return "";
        return $hasil;
    }

    private function bulan3Huruf($bulan): string {
        switch ($bulan) {
            case "01": return "Jan";
            case "02": return "Feb";
            case "03": return "Mar";
            case "04": return "Apr";
            case "05": return "Mei";
            case "06": return "Jun";
            case "07": return "Jul";
            case "08": return "Aug";
            case "09": return "Sep";
            case "10": return "Okt";
            case "11": return "Nov";
            default: return "Des";
        }
    }

    public function yyyymmddTo3Huruf($yyyymmdd): string {
        if ($yyyymmdd == null) return "";
        if ($yyyymmdd == "") return "";
        $ptgl = explode("-", $yyyymmdd);
        $th1 = $ptgl[0];
        $bl1 = $ptgl[1];
        $tg1 = $ptgl[2];
        $namaBulan = $this->bulan3Huruf($bl1);
        return "$tg1-$namaBulan-$th1";
    }

    public function yyyymmddToBulan($yyyymmdd): string {
        if ($yyyymmdd == null) return "";
        if ($yyyymmdd == "") return "";
        $ptgl = explode("-", $yyyymmdd);
        return $ptgl[1];
    }

    public function yyyymmddToTahun($yyyymmdd): string {
        if ($yyyymmdd == null) return 0;
        if ($yyyymmdd == "") return 0;
        $ptgl = explode("-", $yyyymmdd);
        return $ptgl[0];
    }

    public function formatDuit($duit): string {
        return number_format($duit, 0, ",", ".");
    }

    function nilaiString($strink) {
        if (!isset($strink)) return "";
        if ($strink == null) return "";
        return $strink;
    }

    function nilaiDobel($angka) {
        if ($angka == null) return 0;
        if ($angka == "") return 0;
        if (is_numeric($angka)) return $angka;
        if (is_float($angka)) return $angka;
        return 0;
    }

    function nilaiBoolean($bolen) {
        if ($bolen == null) return false;
        if ($bolen == "") return false;
        if ($bolen == 0) return false;
        if ($bolen == 1) return true;
        if ($bolen == "false") return false;
        if ($bolen == "true") return true;
        return $bolen;
    }

    function Terbilang($x){
        $abil = array("","Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
        if ($x < 12)
            return " " . $abil[$x];
        elseif ($x < 20)
            return $this->Terbilang($x - 10) . " Belas";
        elseif ($x < 100)
            return $this->Terbilang($x / 10) . " Puluh" . $this->Terbilang($x % 10);
        elseif ($x < 200)
            return " Seratus" . $this->Terbilang($x - 100);
        elseif ($x < 1000)
            return $this->Terbilang($x / 100) . " Ratus" . $this->Terbilang($x % 100);
        elseif ($x < 2000)
            return " Seribu" . $this->Terbilang($x - 1000);
        elseif ($x < 1000000)
            return $this->Terbilang($x / 1000) . " Ribu" . $this->Terbilang($x % 1000);
        elseif ($x < 1000000000)
            return $this->Terbilang($x / 1000000) . " Juta" . $this->Terbilang($x % 1000000);
    }
}
