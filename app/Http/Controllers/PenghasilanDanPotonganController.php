<?php

namespace App\Http\Controllers;

use App\Kelas\Piranti;
use App\Models\Emp;
use Illuminate\Http\Request;
use App\Models\PenghasilanDanPotongan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Mpdf\Mpdf;

class PenghasilanDanPotonganController extends Controller {
    public PenghasilanDanPotongan $model;

    public function __construct() {
        $this->piranti = new Piranti();
        $this->model = new PenghasilanDanPotongan();
    }

    /**
     * GET /api/penghasilan-dan-potongan
     * Ambil semua data
     */
    public function index() {
        $data = PenghasilanDanPotongan::with(['jenisPenghasilan', 'emp'])->get();
        return response()->json($data);
    }

    /**
     * POST /api/penghasilan-dan-potongan
     * Tambah data baru
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'no_pegawai' => 'required|string|max:10',
            'penghasilan_id' => 'required|string|max:5',
            'jumlah' => 'nullable|numeric',
            'periode' => 'required|string|max:10',
            'keterangan' => 'nullable|string|max:3',
            'user_id' => 'nullable|string|max:10',
        ]);

        $item = PenghasilanDanPotongan::create($validated);

        return response()->json($item, 201);
    }

    /**
     * GET /api/penghasilan-dan-potongan/{id}
     * Tampilkan detail 1 record
     */
    public function show($id) {
        $item = PenghasilanDanPotongan::with(['jenisPenghasilan', 'emp'])->findOrFail($id);
        return response()->json($item);
    }

    /**
     * PUT /api/penghasilan-dan-potongan/{id}
     * Update data
     */
    public function update(Request $request, $id) {
        $item = PenghasilanDanPotongan::findOrFail($id);

        $validated = $request->validate([
            'no_pegawai' => 'sometimes|string|max:10',
            'penghasilan_id' => 'sometimes|string|max:5',
            'jumlah' => 'nullable|numeric',
            'periode' => 'sometimes|string|max:10',
            'keterangan' => 'nullable|string|max:3',
            'user_id' => 'nullable|string|max:10',
        ]);

        $item->update($validated);
        return response()->json($item);
    }

    /**
     * GET /api/penghasilan-dan-potongan/{id}
     * Hapus data
     */
    public function destroy($id) {
        $item = PenghasilanDanPotongan::findOrFail($id);
        $item->delete();

        return response()->json(null, 204);
    }

    public function slipGaji(string $no_pegawai, string $periode) {
        $data = PenghasilanDanPotongan::with("jenisPenghasilan")
            ->where("no_pegawai", "=", $no_pegawai)
            ->where("periode", "=", $periode)
            ->orderBy("penghasilan_id")
            ->get();
        $pegawai = Emp::find($no_pegawai);
        $html = View::make('laporan/payslip', [
            'piranti' => $this->piranti,
            'data' => $data,
            'periode' => $periode,
            'pegawai' => $pegawai,
        ])->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('', 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="slipgaji.pdf"');
    }

    public function listPeriode($no_pegawai) {
        $hasil = PenghasilanDanPotongan::select("periode", DB::raw("MAX(tanggal_proses) as tanggal_proses"))
            ->where("no_pegawai", $no_pegawai)
            ->groupBy("periode")
            ->orderBy("tanggal_proses", "desc")
            ->limit(10)
            ->get();

        return response()->json($hasil);
    }
}
