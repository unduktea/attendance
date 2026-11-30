<?php

namespace App\Http\Controllers;

use App\Models\TrTiket;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\MCounter;

use App\Kelas\Piranti;

class TrTiketController extends Controller {
    public $eror = "";
    private Piranti $piranti;
    private MCounter $counter;
    private TrTiket $model;

    public function __construct() {
        $this->piranti = new Piranti();
        $this->counter = new MCounter();
        $this->model = new TrTiket();
    }

    /**
     * Display a listing of the resource.
     */
    public function index() {
        $tiket = TrTiket::with(['jenisTiket', 'statusTiket'])->get();
        return response()->json($tiket);
    }

    public function filter(Request $request) {
        $tiket = TrTiket::with(['jenisTiket', 'statusTiket'])
            ->when($request->filled('tgl1') && $request->filled('tgl2'), function ($query) use ($request) {
                $query->whereBetween('tanggal', [$request->tgl1, $request->tgl2]);
            })
            ->when(!empty($request->filter_userfrom), function ($query) use ($request) {
                $query->where('user_from', $request->filter_userfrom);
            })
            ->get();

        return response()->json($tiket);
    }

    public function filterBulan(Request $request) {
        // default ke bulan & tahun sekarang jika tidak diisi
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        $tiket = TrTiket::with(['jenizTiket', 'statusTiket'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->when(!empty($request->filter_userfrom), function ($query) use ($request) {
                $query->where('user_from', $request->filter_userfrom);
            })
            ->get();

        return response()->json($tiket);
    }

    private function ambilNomer() {
        $angka = $this->counter->ambilCounter("transaksi tiket");
        $nomer = str_pad($angka, 4, "0", STR_PAD_LEFT);
        $tahunIni = date("Y");
        $bulanIni = date("m");
        $hasil = "TK-".$tahunIni.$bulanIni.$nomer;
        return $hasil;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $pesan  = "Record berhasil diinsert";
        $status = 201; // created
        $data   = null;
        $error  = "";

        $validator = Validator::make($request->all(), [
            'tanggal'      => 'required|string',
            'jenis_tiket'  => 'required|string',
            'value'        => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "pesan" => $validator->errors(),
                "error" => $error,
                "data"  => $data,
            ], 422);
        }

        try {
            $this->model->id = $this->ambilNomer();
            $this->model->tanggal = $request->tanggal;
            $this->model->jenis_tiket = $request->jenis_tiket;
            $this->model->value = $request->value;
            $this->model->keterangan = $request->keterangan;
            $this->model->status = "O";
            $this->model->user_from = $request->user_from;
            $this->model->created_by = $request->user_from;
            $this->model->created_date = today();
            $this->model->save();
            $data = $this->model;
        }
        catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage(); // matikan di production kalau sensitif
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $tiket = TrTiket::with(['jenisTiket', 'statusTiket'])->find($id);
        if (!$tiket) {
            return response()->json(['message' => 'Record tidak ditemukan'], 404);
        }
        return response()->json($tiket);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {
        $pesan = "";
        $status = 200;
        $data = null;
        $error = "";

        $validator = Validator::make($request->all(), [
            'id'           => 'required|string|exists:tr_tiket,id',
            'tanggal'      => 'sometimes|date',
            'jenis_tiket'  => 'sometimes|string',
            'value'        => 'nullable|string',
            'status'       => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "pesan" => $validator->errors(),
                "error" => $error,
                "data"  => $data,
            ], 422);
        }

        try {
            $tiket = TrTiket::find($request->id);
            if (!$tiket) {
                return response()->json([
                    "pesan" => "Record yg dimaksud tidak ditemukan",
                    "error" => $error,
                    "data"  => $data,
                ], 404);
            }
            $tiket->update($request->except('id'));

            $pesan = "Record berhasil diperbarui";
            $data  = $tiket;
        }
        catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage(); // bisa di-comment di production
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $pesan  = "";
        $status = 200;
        $data   = null;
        $error  = "";

        try {
            $tiket = TrTiket::find($id);

            if (!$tiket) {
                return response()->json([
                    "pesan" => "Tiket tidak ditemukan",
                    "error" => $error,
                    "data"  => $data,
                ], 404);
            }

            $tiket->delete();

            $pesan = "Record berhasil dihapus";
            $data  = ["id" => $id]; // opsional: bisa juga kembalikan full data tiket yang dihapus

        } catch (Exception $e) {
            $pesan  = "Terjadi kesalahan pada server";
            $error  = $e->getMessage(); // di production sebaiknya dihapus
            $status = 500;
        }

        return response()->json([
            "pesan" => $pesan,
            "error" => $error,
            "data"  => $data,
        ], $status);
    }
}
